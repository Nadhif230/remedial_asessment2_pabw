@extends('layouts.main')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>
    @if ($errors->any())
        <p role="alert">Email atau kata sandi tidak sesuai.</p>
    @endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email') <br><span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="password">Kata sandi</label><br>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            @error('password') <br><span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label><input name="remember" type="checkbox" value="1"> Ingat saya</label>
        </p>
        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pelamar</a></p>
@endsection
