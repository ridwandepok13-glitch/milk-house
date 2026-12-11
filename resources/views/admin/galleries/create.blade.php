<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Galeri - Milk House</title>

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
            max-width: 600px;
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
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button {
            background: #b5121b;
            color: white;
            padding: 12px 20px;
            border: none;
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
    <h1>Tambah Foto Galeri</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.galleries.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf

        <label>Judul Foto</label>
        <input type="text" name="title" value="{{ old('title') }}" required>

        <label>Deskripsi</label>
        <textarea name="description" rows="4">{{ old('description') }}</textarea>

        <label>Pilih Foto</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit">Simpan Foto</button>
    </form>

    <p style="margin-top: 20px;">
        <a href="{{ route('admin.galleries.index') }}">← Kembali ke Galeri</a>
    </p>
</div>

</body>
</html>