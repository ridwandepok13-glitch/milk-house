<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Gallery;
use App\Models\Article;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProduk = Product::count();
        $totalGaleri = Gallery::count();
        $totalArtikel = Article::count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalGaleri',
            'totalArtikel'
        ));
    }
}