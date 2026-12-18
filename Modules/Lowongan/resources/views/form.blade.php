<form method="POST" action="{{ isset($lowongan) ? route('lowongan.update', $lowongan) : route('lowongan.store') }}">
    @csrf
    @isset($lowongan)
        @method('PUT')
    @endisset

    <p>
        <label for="posisi">Posisi</label><br>
        <input id="posisi" name="posisi" type="text" value="{{ old('posisi', $lowongan->posisi ?? '') }}" required>
        @error('posisi') <br><span role="alert">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="perusahaan">Perusahaan</label><br>
        <input id="perusahaan" name="perusahaan" type="text" value="{{ old('perusahaan', $lowongan->perusahaan ?? '') }}" required>
        @error('perusahaan') <br><span role="alert">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="lokasi_kerja">Lokasi kerja</label><br>
        <input id="lokasi_kerja" name="lokasi_kerja" type="text" value="{{ old('lokasi_kerja', $lowongan->lokasi_kerja ?? '') }}" required>
        @error('lokasi_kerja') <br><span role="alert">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="deskripsi">Deskripsi</label><br>
        <textarea id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $lowongan->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <br><span role="alert">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="gaji">Gaji (rupiah)</label><br>
        <input id="gaji" name="gaji" type="number" min="0" value="{{ old('gaji', $lowongan->gaji ?? '') }}">
        @error('gaji') <br><span role="alert">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Simpan</button>
    <a href="{{ route('lowongan.index') }}">Batal</a>
</form>
