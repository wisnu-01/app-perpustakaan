@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
    <h1>Profil Pengguna</h1>

    <style>
        .profile-card { border: 1px solid #d1d5db; border-radius: 6px; padding: 16px 20px; margin-bottom: 24px; background: #f8fafc; }
        .profile-card p { margin: 8px 0; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="password"] { width: 100%; max-width: 420px; padding: 8px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 4px; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
    </style>

    <div class="profile-card">
        <p><strong>Nama:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
    </div>

    <h2>Ganti Password</h2>

    <form action="{{ route('profile.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label for="current_password">Password Lama</label>
        <input type="password" name="current_password" id="current_password">
        @error('current_password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password">Password Baru</label>
        <input type="password" name="password" id="password">
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password_confirmation">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" id="password_confirmation">

        <br><br>
        <button type="submit" class="btn">Simpan Password Baru</button>
    </form>
@endsection