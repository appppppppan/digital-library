<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {

            Book::create([
                'category_id' => Category::inRandomOrder()->first()->id,
                'title' => "Sample Book $i",
                'author' => "Author $i",
                'publisher' => "Publisher $i",
                'publication_year' => rand(2015, 2025),
                'description' => "Description Book $i",
                'cover_image_path' => "covers/default.jpg",
            ]);

        }
    }
}
