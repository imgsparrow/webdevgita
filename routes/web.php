<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;

// Soal Nomor 2 & 5: Halaman Utama Daftar Artikel (Cari & Urutkan)
Route::get('/articles', [ArticleController::class, 'index']);

// Soal Nomor 3 & 4: Halaman Detail Single Artikel
Route::get('/articles/{slug}', [ArticleController::class, 'show']);

// Soal Nomor 4: Aksi Mengubah Komentar (PUT)
Route::put('/comments/{id}', [CommentController::class, 'update'])->name('comments.update');

// Soal Nomor 3: Aksi Menghapus Komentar (DELETE)
Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');

// URL untuk Reset Database, Seeder & Auto-create Data Palsu
Route::get('/gas-migrate', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh --seed');
    return 'Database sukses direset dan diisi otomatis dengan 3 kategori, 30 artikel, serta 10-20 komentar acak per artikel!';
});
