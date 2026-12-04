<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Member;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'user', 'loanItems.book'])
            ->latest()
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function report(Request $request)
    {
        $body = ['data' => [], 'meta' => null];

        try {
            $response = Http::get(config('services.internal_api.base_url').'/api/loans', [
                'page' => $request->query('page', 1),
            ]);

            if ($response->successful()) {
                $body = $response->json();
            }
        } catch (ConnectionException $e) {
            // Server internal API (port 8011) tidak bisa dihubungi - tabel laporan tampil kosong.
        }

        return view('loans.report', [
            'loans' => $body['data'] ?? [],
            'meta' => $body['meta'] ?? null,
        ]);
    }

    public function create()
    {
        $members = Member::where('status', 'aktif')->orderBy('nama')->get();
        $books = Book::where('stok', '>', 0)->orderBy('judul')->get();

        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'required|integer|exists:books,id|distinct',
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.',
            'book_ids.required' => 'Pilih minimal satu buku untuk dipinjam.',
            'book_ids.min' => 'Pilih minimal satu buku untuk dipinjam.',
            'book_ids.*.distinct' => 'Buku yang sama tidak boleh dipilih ganda dalam satu transaksi.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                foreach ($validated['book_ids'] as $bookId) {
                    $book = Book::lockForUpdate()->findOrFail($bookId);
                    if ($book->stok < 1) {
                        throw new \RuntimeException("Stok buku \"{$book->judul}\" tidak mencukupi.");
                    }
                }

                $loan = Loan::create([
                    'member_id' => $validated['member_id'],
                    'user_id' => auth()->id(),
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_kembali' => $validated['tanggal_kembali'],
                    'tanggal_dikembalikan' => null,
                    'status' => 'dipinjam',
                ]);

                foreach ($validated['book_ids'] as $bookId) {
                    LoanItem::create([
                        'loan_id' => $loan->id,
                        'book_id' => $bookId,
                    ]);

                    Book::where('id', $bookId)->decrement('stok', 1);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['book_ids' => $e->getMessage()]);
        }

        return redirect()->route('loans.index')
            ->with('success', 'Transaksi peminjaman berhasil disimpan.');
    }

    public function show(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book.category'])->findOrFail($id);

        return view('loans.show', compact('loan'));
    }

    public function edit(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book'])->findOrFail($id);
        $members = Member::orderBy('nama')->get();
        $users = \App\Models\User::orderBy('name')->get();

        return view('loans.edit', compact('loan', 'members', 'users'));
    }

    public function update(Request $request, string $id)
    {
        $loan = Loan::findOrFail($id);

        $validated = $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'user_id' => 'required|integer|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan,terlambat',
            'tanggal_dikembalikan' => 'nullable|date',
        ]);

        $loan->update([
            'member_id' => $validated['member_id'],
            'user_id' => $validated['user_id'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'status' => $validated['status'],
            'tanggal_dikembalikan' => $validated['status'] === 'dikembalikan'
                ? ($validated['tanggal_dikembalikan'] ?? now()->toDateString())
                : null,
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $loan = Loan::with('loanItems')->findOrFail($id);

        DB::transaction(function () use ($loan) {
            if ($loan->status !== 'dikembalikan') {
                foreach ($loan->loanItems as $item) {
                    Book::where('id', $item->book_id)->increment('stok', 1);
                }
            }

            $loan->delete();
        });

        return redirect()->route('loans.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    // Method khusus fitur kembalikan (Tugas)
    public function kembalikan(string $id)
    {
        $loan = Loan::with('loanItems')->findOrFail($id);

        if ($loan->status === 'dikembalikan') {
            return redirect()->route('loans.index')
                ->with('success', 'Transaksi peminjaman ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($loan) {
            foreach ($loan->loanItems as $item) {
                Book::where('id', $item->book_id)->increment('stok', 1);
            }

            $loan->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => now()->toDateString(),
            ]);
        });

        return redirect()->route('loans.index')
            ->with('success', 'Buku telah dikembalikan dan stok berhasil diperbarui.');
    }
}