<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Siswa - Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="app">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>📚 Menu</h3>

<a href="{{ route('siswa.dashboard') }}">📊 Dashboard</a>
<a href="{{ route('siswa.katalog') }}">📚 Katalog Buku</a>

<p style="color:white; margin-top:15px;">Transaksi</p>

<a href="{{ route('siswa.peminjaman') }}">📦 Peminjaman</a>
<a href="{{ route('siswa.pengembalian') }}">🔁 Pengembalian</a>

        <a href="#"
           class="logout"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           🚪 Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>