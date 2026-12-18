@extends('layouts.main')

@section('title', 'Dashboard Pelamar')

@section('content')
    <h2>Dashboard Pelamar</h2>
    <p>Selamat datang, {{ auth()->user()->name }}.</p>
    <h3>Lamaran Saya</h3>
    @if ($lamarans->isEmpty())
        <p>Anda belum mengirim lamaran.</p>
    @else
        <ul>
            @foreach ($lamarans as $lamaran)
                <li>{{ $lamaran->lowongan->posisi }} di {{ $lamaran->lowongan->perusahaan }} — {{ $lamaran->created_at->format('d-m-Y') }}</li>
            @endforeach
        </ul>
    @endif
@endsection
