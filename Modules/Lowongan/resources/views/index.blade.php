@extends('layouts.main')

@section('title', 'Lowongan')

@section('content')
    <h2>Daftar Lowongan Kerja</h2>
    <form method="GET" action="{{ route('lowongan.index') }}">
        <label for="q">Cari posisi, perusahaan, atau lokasi</label>
        <input id="q" name="q" type="search" value="{{ request('q') }}">
        <button type="submit">Cari</button>
        @if (request()->filled('q'))
            <a href="{{ route('lowongan.index') }}">Hapus pencarian</a>
        @endif
    </form>

    @if (auth()->user()->role === 'admin')
        <p><a href="{{ route('lowongan.create') }}">Tambah lowongan</a></p>
    @endif

    @if ($lowongans->isEmpty())
        <p>Belum ada lowongan yang sesuai.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Posisi</th>
                    <th>Perusahaan</th>
                    <th>Lokasi</th>
                    <th>Gaji</th>
                    @if (auth()->user()->role === 'admin')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($lowongans as $lowongan)
                    <tr>
                        <td>
                            <strong>{{ $lowongan->posisi }}</strong>
                            @if ($lowongan->deskripsi)
                                <details><summary>Deskripsi</summary>{{ $lowongan->deskripsi }}</details>
                            @endif
                        </td>
                        <td>{{ $lowongan->perusahaan }}</td>
                        <td>{{ $lowongan->lokasi_kerja }}</td>
                        <td>{{ $lowongan->gaji === null ? 'Tidak dicantumkan' : 'Rp '.number_format($lowongan->gaji, 0, ',', '.') }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td>
                                <a href="{{ route('lowongan.edit', $lowongan) }}">Edit</a>
                                <form method="POST" action="{{ route('lowongan.destroy', $lowongan) }}" onsubmit="return confirm('Hapus lowongan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $lowongans->links() }}
    @endif
@endsection
