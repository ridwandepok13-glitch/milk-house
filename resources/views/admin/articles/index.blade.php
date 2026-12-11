<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Artikel - Milk House</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f5;
            padding: 30px;
        }

        h1 {
            color: #b5121b;
        }

        .btn {
            display: inline-block;
            background: #b5121b;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #b5121b;
            color: white;
        }

        button {
            background: #b5121b;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <h1>Kelola Artikel</h1>

    <a href="{{ route('admin.dashboard') }}" class="btn">Kembali</a>
    <a href="{{ route('admin.articles.create') }}" class="btn">+ Tambah Artikel</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi Artikel</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        @forelse($articles as $article)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ Str::limit($article->content, 70) }}</td>
                <td>
                    @if($article->image)
                        <img src="{{ asset('storage/'.$article->image) }}" width="70">
                    @else
                        Tidak ada gambar
                    @endif
                </td>
                <td>
                    <form action="{{ route('admin.articles.destroy', $article->id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada artikel.</td>
            </tr>
        @endforelse
    </table>

</body>
</html>