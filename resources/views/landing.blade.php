<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang di Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #3498db, #2ecc71);
            color: #fff;
        }

        /* WRAPPER */
        .landing-wrapper {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100%;
            text-align: center;
            padding: 20px;
        }

        h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        p {
            font-size: 18px;
            margin-bottom: 30px;
        }

        /* BUTTON */
        .btn {
            padding: 12px 25px;
            margin: 0 10px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            background-color: #2980b9;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #1c5980;
        }

        /* INFO CARD */
        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 40px;
        }

        .card {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 10px;
            min-width: 200px;
            max-width: 250px;
            backdrop-filter: blur(5px);
        }

        .card h3 {
            margin-bottom: 10px;
            font-size: 20px;
        }

        .card p {
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            h1 {
                font-size: 36px;
            }

            .cards {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="landing-wrapper">
    <h1>Selamat Datang di Perpustakaan</h1>
    <p>Kelola buku, peminjaman, dan anggota dengan mudah.</p>

    <div>
        <a href="{{ route('login') }}" class="btn">Login</a>
        <a href="{{ route('register') }}" class="btn">Register</a>
    </div>

    <div class="cards">
        <div class="card">
            <h3>📚 Data Buku</h3>
            <p>Lihat seluruh koleksi buku yang tersedia di perpustakaan.</p>
        </div>
        <div class="card">
            <h3>🔄 Peminjaman</h3>
            <p>Pinjam dan kembalikan buku dengan mudah melalui sistem ini.</p>
        </div>
        <div class="card">
            <h3>👥 Anggota</h3>
            <p>Kelola data anggota dan akses mereka ke perpustakaan.</p>
        </div>
    </div>
</div>

</body>
</html>