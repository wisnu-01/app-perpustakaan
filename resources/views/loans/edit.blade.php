@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
    <h1>Edit Peminjaman #{{ $loan->id }}</h1>
    <p><a href="{{ route('loans.index') }}">← Kembali ke daftar peminjaman</a></p>

    <style>
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
    </style>

    <form action="{{ route('loans.update', $loan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="member_id">Anggota</label>
        <select name="member_id" id="member_id">
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected(old('member_id', $loan->member_id) == $member->id)>
                    {{ $member->nama }} ({{ $member->nim }})
                </option>
            @endforeach
        </select>
        @error('member_id') <div class="error">{{ $message }}</div> @enderror

        <label for="user_id">Petugas</label>
        <select name="user_id" id="user_id">
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('user_id', $loan->user_id) == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id') <div class="error">{{ $message }}</div> @enderror

        <label for="tanggal_pinjam">Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', $loan->tanggal_pinjam) }}">
        @error('tanggal_pinjam') <div class="error">{{ $message }}</div> @enderror

        <label for="tanggal_kembali">Tanggal Tenggat Kembali</label>
        <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', $loan->tanggal_kembali) }}">
        @error('tanggal_kembali') <div class="error">{{ $message }}</div> @enderror

        <label for="status">Status</label>
        <select name="status" id="status">
            <option value="dipinjam" @selected(old('status', $loan->status) == 'dipinjam')>Dipinjam</option>
            <option value="dikembalikan" @selected(old('status', $loan->status) == 'dikembalikan')>Dikembalikan</option>
            <option value="terlambat" @selected(old('status', $loan->status) == 'terlambat')>Terlambat</option>
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror

        <label for="tanggal_dikembalikan">Tanggal Dikembalikan (opsional)</label>
        <input type="date" name="tanggal_dikembalikan" id="tanggal_dikembalikan" value="{{ old('tanggal_dikembalikan', $loan->tanggal_dikembalikan) }}">
        @error('tanggal_dikembalikan') <div class="error">{{ $message }}</div> @enderror

        <br>
        <button type="submit" class="btn">Perbarui Peminjaman</button>
    </form>
@endsection