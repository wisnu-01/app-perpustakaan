@extends('layouts.app')

@section('title', 'Catat Peminjaman')

@section('content')
    <h1>Catat Peminjaman Baru</h1>
    <p><a href="{{ route('loans.index') }}">← Kembali ke daftar peminjaman</a></p>

    <style>
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        .checkbox-group { margin-top: 6px; border: 1px solid #d1d5db; padding: 10px; border-radius: 4px; }
        .checkbox-item { display: flex; align-items: center; gap: 8px; margin: 6px 0; }
        .checkbox-item input { width: auto; margin: 0; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
    </style>

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <label for="member_id">Anggota (Aktif)</label>
        <select name="member_id" id="member_id">
            <option value="">-- Pilih Anggota --</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                    {{ $member->nama }} ({{ $member->nim }})
                </option>
            @endforeach
        </select>
        @error('member_id') <div class="error">{{ $message }}</div> @enderror

        <label for="user_id">Petugas</label>
        <select name="user_id" id="user_id">
            <option value="">-- Pilih Petugas --</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id') <div class="error">{{ $message }}</div> @enderror

        <label for="tanggal_pinjam">Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}">
        @error('tanggal_pinjam') <div class="error">{{ $message }}</div> @enderror

        <label for="tanggal_kembali">Tanggal Tenggat Kembali</label>
        <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}">
        @error('tanggal_kembali') <div class="error">{{ $message }}</div> @enderror

        <label>Pilih Buku yang Dipinjam</label>
        <div class="checkbox-group">
            @forelse ($books as $book)
                <div class="checkbox-item">
                    <input
                        type="checkbox"
                        name="book_ids[]"
                        id="book_{{ $book->id }}"
                        value="{{ $book->id }}"
                        @checked(in_array($book->id, old('book_ids', [])))
                    >
                    <label for="book_{{ $book->id }}" style="margin: 0; font-weight: normal;">
                        {{ $book->judul }} (Stok: {{ $book->stok }})
                    </label>
                </div>
            @empty
                <p style="margin: 0;">Tidak ada buku dengan stok tersedia.</p>
            @endforelse
        </div>
        @error('book_ids') <div class="error">{{ $message }}</div> @enderror
        @error('book_ids.*') <div class="error">{{ $message }}</div> @enderror

        <br>
        <button type="submit" class="btn">Simpan Peminjaman</button>
    </form>
@endsection