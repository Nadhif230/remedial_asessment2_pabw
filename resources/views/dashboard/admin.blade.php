@extends('layouts.main')

@section('title', 'Dashboard Admin')

@section('content')
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, {{ auth()->user()->name }}.</p>
    <ul>
        <li>Jumlah lowongan: {{ $jumlahLowongan }}</li>
        <li>Jumlah lamaran: {{ $jumlahLamaran }}</li>
    </ul>
    <p><a href="{{ route('lowongan.create') }}">Tambah lowongan baru</a></p>
@endsection
