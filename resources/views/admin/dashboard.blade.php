<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Milk House</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f5;
            display: flex;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #b5121b;
            color: white;
            padding: 25px 20px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 10px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #8e0e15;
        }

        .main {
            flex: 1;
            padding: 35px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #b5121b;
            margin-bottom: 8px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #b5121b;
        }

        .total {
            font-size: 32px;
            color: #b5121b;
            font-weight: bold;
        }

        .summary {
            display: flex;
            gap: 20px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .summary .card {
            flex: 1;
            min-width: 180px;
        }

        .download-btn {
            display: inline-block;
            margin-top: 25px;
            background: #b5121b;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
        }

        .download-btn:hover {
            background: #8e0e15;
        }

        button {
            background: transparent;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            padding: 13px 10px;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>🥛 Milk House</h2>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.products.index') }}">Kelola Produk</a>
        <a href="{{ route('admin.galleries.index') }}">Kelola Galeri</a>
        <a href="{{ route('admin.articles.index') }}">Kelola Artikel</a>
        <a href="/">Lihat Website</a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="main">
        <div class="header">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di halaman administrator Milk House.</p>
        </div>

        <div class="card">
            <h3>Halo, {{ session('admin_name') }}!</h3>
            <p>Selamat mengelola website Milk House.</p>
        </div>

        <div class="summary">

            <div class="card">
                <h3>Total Produk</h3>
                <p class="total">{{ $totalProduk }}</p>
            </div>

            <div class="card">
                <h3>Total Galeri</h3>
                <p class="total">{{ $totalGaleri }}</p>
            </div>

            <div class="card">
                <h3>Total Artikel</h3>
                <p class="total">{{ $totalArtikel }}</p>
            </div>

        </div>

        <a href="{{ route('admin.reports.pdf') }}" class="download-btn">
            Download Laporan PDF
        </a>

    </main>

</body>
</html>