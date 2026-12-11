<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Artikel - Milk House</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f5;
            padding: 30px;
        }

        h1 {
            color: #b5121b;
        }

        form {
            background: white;
            padding: 25px;
            max-width: 600px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px;
            box-sizing: border-box;
        }

        button, a {
            background: #b5121b;
            color: white;
            padding: 10px 15px;
            border: none;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <h1>Tambah Artikel</h1>

    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Judul Artikel</label>
        <input type="text" name="title" value="{{ old('title') }}" required>

        <label>Isi Artikel</label>
        <textarea name="content" rows="7" required>{{ old('content') }}</textarea>

        <label>Gambar Artikel</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Simpan Artikel</button>
        <a href="{{ route('admin.articles.index') }}">Kembali</a>
    </form>

</body>
</html>