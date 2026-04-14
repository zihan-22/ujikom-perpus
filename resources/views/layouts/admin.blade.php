<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin | Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">📚 Admin Perpustakaan</span>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-sm btn-danger">Logout</button>
    </form>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 bg-light min-vh-100 p-3">
            <h6 class="text-muted">MENU</h6>
            <ul class="nav flex-column">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">🏠 Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('books.index') }}">📚 Data Buku</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('members.index') }}">👥 Anggota</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('loans.index') }}">🔄 Peminjaman</a>
                </li>

            </ul>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-4">
            @yield('content')
        </div>

    </div>
</div>

</body>
</html>