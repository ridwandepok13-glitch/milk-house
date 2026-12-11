<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Gallery;
use App\Models\Article;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function download()
    {
        $products = Product::all();
        $galleries = Gallery::all();
        $articles = Article::all();

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'products',
            'galleries',
            'articles'
        ));

        return $pdf->download('Laporan-Milk-House.pdf');
    }
}