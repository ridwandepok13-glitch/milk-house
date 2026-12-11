<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Milk House</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #b5121b;
        }

        h2 {
            color: #b5121b;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #b5121b;
            color: white;
        }
    </style>
</head>
<body>

    <h1>LAPORAN MILK HOUSE</h1>
    <p style="text-align: center;">
        Laporan Data Produk, Galeri, dan Artikel
    </p>

    <p>Tanggal: {{ date('d-m-Y') }}</p>

    <h2>Data Produk</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category }}</td>
            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <h2>Data Galeri</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Judul Galeri</th>
            <th>Deskripsi</th>
        </tr>

        @foreach($galleries as $gallery)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $gallery->title }}</td>
            <td>{{ $gallery->description }}</td>
        </tr>
        @endforeach
    </table>

    <h2>Data Artikel</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Judul Artikel</th>
            <th>Isi Artikel</th>
        </tr>

        @foreach($articles as $article)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $article->title }}</td>
            <td>{{ $article->content }}</td>
        </tr>
        @endforeach
    </table>

</body>
</html>