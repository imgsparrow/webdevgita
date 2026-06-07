<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index(Request $request)
{
    $query = Article::query();

    // 1. Fitur Pencarian berdasarkan judul atau isi konten
    if ($request->has('search') && $request->search != '') {
        $cari = $request->search;
        $query->where(function($q) use ($cari) {
            $q->where('title', 'like', '%' . $cari . '%')
              ->orWhere('content', 'like', '%' . $cari . '%');
        });
    }

    // 2. Filter Berdasarkan Kategori
    if ($request->has('category') && $request->category != '') {
        $query->where('category_id', $request->category);
    }

    // 3. Fitur Urutkan hasil pencarian berdasarkan nama A-Z dan Z-A
    if ($request->has('sort')) {
        if ($request->sort == 'az') {
            $query->orderBy('title', 'asc');
        } elseif ($request->sort == 'za') {
            $query->orderBy('title', 'desc');
        }
    }

    // Ambil semua artikel
    $articles = $query->get();

    // Ambil semua data kategori dari database untuk isi dropdown
    $categories = \App\Models\Category::all();

    // Kirim data artikel dan kategori ke view
    return view('articles.index', compact('articles', 'categories'));
}

    public function show($slug)
    {
        // Mengambil satu artikel beserta relasi kategori dan komentarnya
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('articles.show', compact('article'));
    }
}
