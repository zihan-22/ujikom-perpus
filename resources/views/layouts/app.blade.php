<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Peminjaman Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
</head>
<body>
    <div style="display: flex">

        <!-- SIDEBAR -->
        <div class="sidebar">

            <h3>📚 Menu</h3>

            <a href="{{ route('admin.dashboard') }}" 
   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
   Dashboard
</a>

<a href="{{ route('admin.books.index') }}" 
   class="{{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
   Data Buku
</a>

<a href="{{ route('admin.loans.index') }}" 
   class="{{ request()->routeIs('admin.loans.*') ? 'active' : '' }}">
   Peminjaman
</a>

<a href="{{ route('admin.members.index') }}" 
   class="{{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
   Data Anggota
</a>

            <!-- LOGOUT -->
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