<nav aria-label="Navigasi utama">
    <a href="{{ route('dashboard') }}">Dashboard</a> |
    <a href="{{ route('lowongan.index') }}">Lowongan</a> |
    <a href="{{ route('lamaran.index') }}">Lamaran</a> |
    <a href="{{ route('profile') }}">Profile</a>
    @if (auth()->user()->role === 'admin')
        | <a href="{{ route('lowongan.create') }}">Tambah Lowongan</a>
    @endif
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</nav>
