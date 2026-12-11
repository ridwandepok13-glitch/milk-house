<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Milk House - Company Profile</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff;
            color: #333;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: #b5121b;
            color: white;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 { font-size: 26px; }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }

        nav a:hover { color: #ffdada; }

        nav a.admin-link {
            background: white;
            color: #b5121b;
            padding: 10px 15px;
            border-radius: 6px;
        }

        nav a.admin-link:hover {
            background: #ffdada;
        }

        .hero {
            min-height: 450px;
            display: flex;
            align-items: center;
            padding: 60px 8%;
            background: #fff1f1;
        }

        .hero-content { max-width: 600px; }

        .hero h1 {
            font-size: 48px;
            color: #b5121b;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background: #b5121b;
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
        }

        section {
            padding: 60px 8%;
            text-align: center;
        }

        section h2 {
            color: #b5121b;
            font-size: 32px;
            margin-bottom: 20px;
        }

        .products,
        .gallery,
        .articles {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .card,
        .gallery-card,
        .article-card {
            width: 280px;
            background: #fff1f1;
            border-radius: 12px;
            overflow: hidden;
            text-align: left;
        }

        .card { padding: 25px; }

        .card h3,
        .gallery-card h3,
        .article-card h3 {
            color: #b5121b;
            margin-bottom: 10px;
        }

        .product-image,
        .gallery-card img,
        .article-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-info,
        .gallery-info,
        .article-info {
            padding: 18px;
        }

        .product-info p,
        .gallery-info p,
        .article-info p {
            line-height: 1.6;
        }

        .price {
            color: #b5121b;
            font-weight: bold;
            margin-top: 10px;
        }

        .article-content {
            white-space: pre-line;
            overflow-wrap: break-word;
        }

        footer {
            background: #b5121b;
            color: white;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 700px) {
            nav { flex-direction: column; }

            nav a {
                margin: 5px;
                display: inline-block;
            }

            .hero h1 { font-size: 36px; }
        }
    </style>
</head>

<body>

<nav>
    <h2>🥛 Milk House</h2>

    <div>
        <a href="#beranda">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#produk">Produk</a>
        <a href="#galeri">Galeri</a>
        <a href="#artikel">Artikel</a>
        <a href="#kontak">Kontak</a>
        <a href="{{ route('admin.login') }}" class="admin-link">Panel Admin</a>
    </div>
</nav>

<div class="hero" id="beranda">
    <div class="hero-content">
        <h1>Kesegaran Susu Setiap Hari</h1>
        <p>
            Milk House menghadirkan produk susu berkualitas
            dengan rasa yang lezat dan kesegaran terbaik
            untuk menemani aktivitas keluarga Anda.
        </p>
        <a href="#produk" class="btn">Lihat Produk</a>
    </div>
</div>

<section id="tentang">
    <h2>Tentang Milk House</h2>
    <p>
        Milk House merupakan usaha yang bergerak di bidang
        produk susu dan olahan susu. Kami berkomitmen
        menyediakan produk berkualitas untuk pelanggan.
    </p>
</section>

<section id="produk">
    <h2>Produk Kami</h2>
    <div class="products">
        @forelse ($products as $product)
            <div class="card">
                @if ($product->image)
                    <img class="product-image"
                         src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}">
                @endif
                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->category }}</p>
                    <p>{{ $product->description }}</p>
                    <p class="price">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        @empty
            <p>Belum ada produk yang tersedia.</p>
        @endforelse
    </div>
</section>

<section id="galeri">
    <h2>Galeri Milk House</h2>
    <div class="gallery">
        @forelse ($galleries as $gallery)
            <div class="gallery-card">
                <img src="{{ asset('storage/' . $gallery->image) }}"
                     alt="{{ $gallery->title }}">
                <div class="gallery-info">
                    <h3>{{ $gallery->title }}</h3>
                    <p>{{ $gallery->description }}</p>
                </div>
            </div>
        @empty
            <p>Belum ada foto galeri.</p>
        @endforelse
    </div>
</section>

<section id="artikel">
    <h2>Artikel Milk House</h2>
    <div class="articles">
        @forelse ($articles as $article)
            <div class="article-card">
                @if ($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}"
                         alt="{{ $article->title }}">
                @endif
                <div class="article-info">
                    <h3>{{ $article->title }}</h3>
                    <p class="article-content">{{ $article->content }}</p>
                </div>
            </div>
        @empty
            <p>Belum ada artikel yang diterbitkan.</p>
        @endforelse
    </div>
</section>

<section id="kontak">
    <h2>Hubungi Kami</h2>
    <p>Email: milkhouse@gmail.com</p>
    <p>Telepon: 08xxxxxxxxxx</p>
</section>

<footer>
    <p>&copy; 2026 Milk House. All Rights Reserved.</p>
</footer>

</body>
</html>