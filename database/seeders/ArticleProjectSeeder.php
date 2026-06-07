<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Article;
use App\Models\Comment;

class ArticleProjectSeeder extends Seeder
{
    public function run()
    {
        // a. Membuat 3 kategori manual memakai looping standar
        $kategori = ['Teknologi', 'Edukasi', 'Gaya Hidup'];
        foreach ($kategori as $nama) {
            Category::create([
                'name' => $nama,
                'slug' => strtolower(str_replace(' ', '-', $nama))
            ]);
        }

        // b. Membuat 30 artikel baru
        Article::factory(30)->create()->each(function ($artikel) {

            // c. Menambahkan 10-20 komentar acak pada setiap artikel
            $jumlahKomentar = rand(10, 20);

            for ($i = 1; $i <= $jumlahKomentar; $i++) {
                Comment::factory()->create([
                    'article_id' => $artikel->id
                ]);
            }

        });
    }
}
