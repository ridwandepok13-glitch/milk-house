<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Gallery;
use App\Models\Article;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ReportController;

// Halaman Utama
Route::get('/', function () {
    $products = Product::latest()->get();
    $galleries = Gallery::latest()->get();
    $articles = Article::latest()->get();

    return view('home', compact(
        'products',
        'galleries',
        'articles'
    ));
});

// Login Admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');

// Halaman Admin
Route::middleware('admin')->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // CRUD Produk
    Route::prefix('admin/products')->name('admin.products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
    });

    // CRUD Galeri
    Route::prefix('admin/galleries')->name('admin.galleries.')->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('index');
        Route::get('/create', [GalleryController::class, 'create'])->name('create');
        Route::post('/', [GalleryController::class, 'store'])->name('store');
        Route::delete('/{gallery}', [GalleryController::class, 'destroy'])->name('destroy');
    });

    // CRUD Artikel
    Route::prefix('admin/articles')->name('admin.articles.')->group(function () {
        Route::get('/', [ArticleController::class, 'index'])->name('index');
        Route::get('/create', [ArticleController::class, 'create'])->name('create');
        Route::post('/', [ArticleController::class, 'store'])->name('store');
        Route::delete('/{article}', [ArticleController::class, 'destroy'])->name('destroy');
    });

    // Laporan PDF
    Route::get('/admin/reports/pdf', [ReportController::class, 'download'])
        ->name('admin.reports.pdf');
});