<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Milk House</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f5;
            padding: 35px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #b5121b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button {
            background: #b5121b;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        a {
            color: #b5121b;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah Produk Susu</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Produk</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Kategori</label>
        <select name="category" required>
            <option value="">Pilih Kategori</option>
            <option value="Susu Segar">Susu Segar</option>
            <option value="Yogurt">Yogurt</option>
            <option value="Keju">Keju</option>
            <option value="Olahan Susu">Olahan Susu</option>
        </select>

        <label>Deskripsi</label>
        <textarea name="description" rows="4">{{ old('description') }}</textarea>

        <label>Harga (Rp)</label>
        <input type="number" name="price" min="0"
               value="{{ old('price') }}" required>

        <label>Foto Produk</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Simpan Produk</button>
    </form>

    <p style="margin-top: 20px;">
        <a href="{{ route('admin.products.index') }}">← Kembali ke Daftar Produk</a>
    </p>
</div>

</body>
</html>