<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Article;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1a. Membuat 3 kategori artikel baru
        Category::create(['name' => 'Teknologi']);
        Category::create(['name' => 'Kuliner']);
        Category::create(['name' => 'Edukasi']);

        // 1b. Membuat 30 artikel baru dengan kategori acak
        $articles = Article::factory()->count(30)->create();

        // 1c. Mengisi 10-20 komentar acak pada setiap artikel
        foreach ($articles as $article) {
            $faker = \Faker\Factory::create();

            // Acak jumlah komentar antara 10 sampai 20 komentar
            $jumlahKomentar = rand(10, 20);

            for ($i = 0; $i < $jumlahKomentar; $i++) {
                Comment::create([
                    'article_id' => $article->id,
                    'body' => $faker->sentence()
                ]);
            }
        }
    }
}
