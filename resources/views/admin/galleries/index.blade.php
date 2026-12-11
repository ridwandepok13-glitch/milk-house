<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - Milk House</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f5;
            padding: 35px;
        }

        h1 {
            color: #b5121b;
            margin-bottom: 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .btn {
            background: #b5121b;
            color: white;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        }

        .item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .item h3 {
            color: #b5121b;
            margin: 12px 0 8px;
        }

        button {
            background: #555;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 12px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <div class="top">
        <h1>Galeri Milk House</h1>

        <a href="{{ route('admin.galleries.create') }}" class="btn">
            + Tambah Foto
        </a>
    </div>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="gallery">
        @forelse ($galleries as $gallery)
            <div class="item">
                <img src="{{ asset('storage/' . $gallery->image) }}"
                     alt="{{ $gallery->title }}">

                <h3>{{ $gallery->title }}</h3>
                <p>{{ $gallery->description }}</p>

                <form action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus foto ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit">Hapus Foto</button>
                </form>
            </div>
        @empty
            <p>Belum ada foto galeri.</p>
        @endforelse
    </div>

    <p style="margin-top: 25px;">
        <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
    </p>

</body>
</html>