@extends('layouts.main')

@section('title', 'Daftar')

@section('content')
    <h2>Daftar Pelamar</h2>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <p>
            <label for="name">Nama</label><br>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required>
            @error('name') <br><span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            @error('email') <br><span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="password">Kata sandi (minimal 8 karakter)</label><br>
            <input id="password" name="password" type="password" required>
            @error('password') <br><span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="password_confirmation">Ulangi kata sandi</label><br>
            <input id="password_confirmation" name="password_confirmation" type="password" required>
        </p>
        <button type="submit">Daftar</button>
    </form>
    <p>Sudah memiliki akun? <a href="{{ route('login') }}">Login</a></p>
@endsection
