@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <h1>Detail Peminjaman #{{ $loan->id }}</h1>
    <p><a href="{{ route('loans.index') }}">← Kembali ke daftar peminjaman</a></p>

    <table>
        <tr>
            <th style="width: 200px;">Anggota</th>
            <td>{{ $loan->member->nama ?? '-' }} ({{ $loan->member->nim ?? '-' }})</td>
        </tr>
        <tr>
            <th>Petugas</th>
            <td>{{ $loan->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Pinjam</th>
            <td>{{ $loan->tanggal_pinjam }}</td>
        </tr>
        <tr>
            <th>Tanggal Tenggat Kembali</th>
            <td>{{ $loan->tanggal_kembali }}</td>
        </tr>
        <tr>
            <th>Tanggal Dikembalikan</th>
            <td>{{ $loan->tanggal_dikembalikan ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                <span class="badge badge-{{ $loan->status }}">
                    {{ $loan->status }}
                </span>
            </td>
        </tr>
    </table>

    <h2 style="margin-top: 24px;">Daftar Buku Dipinjam</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th>Penulis</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loan->loanItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->book->judul ?? '-' }}</td>
                    <td>{{ $item->book->category->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->book->penulis ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Tidak ada item buku.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($loan->status !== 'dikembalikan')
        <p style="margin-top: 20px;">
            <form class="inline" action="{{ route('loans.kembalikan', $loan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="btn" onclick="return confirm('Tandai peminjaman ini sebagai dikembalikan?')">Kembalikan Buku</button>
            </form>
        </p>
    @endif
@endsection