<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $authors = Author::all();
        $genres = Genre::all();

        $books = [
            [
                'cover_image' => 'https://picsum.photos/200/300',
                'title' => 'Bumi',
                'author_id' => $authors->random()->id,
                'genre_id' => $genres->where('name', 'Fiksi')->first()->id ?? $genres->random()->id,
                'year_published' => 2014,
                'price' => 85000,
                'stock' => 10,
            ],
            [
                'cover_image' => 'https://picsum.photos/200/300',
                'title' => 'Laskar Pelangi',
                'author_id' => $authors->where('name', 'Andrea Hirata')->first()->id ?? $authors->random()->id,
                'genre_id' => $genres->where('name', 'Motivasi')->first()->id ?? $genres->random()->id,
                'year_published' => 2005,
                'price' => 95000,
                'stock' => 8,
            ],
            [
                'cover_image' => 'https://picsum.photos/200/300',
                'title' => 'Supernova: Ksatria, Putri, dan Bintang Jatuh',
                'author_id' => $authors->where('name', 'Dee Lestari')->first()->id ?? $authors->random()->id,
                'genre_id' => $genres->where('name', 'Fiksi')->first()->id ?? $genres->random()->id,
                'year_published' => 2001,
                'price' => 78000,
                'stock' => 12,
            ],
            [
                'cover_image' => 'https://picsum.photos/200/300',
                'title' => 'Ayat-Ayat Cinta',
                'author_id' => $authors->where('name', 'Habiburrahman El Shirazy')->first()->id ?? $authors->random()->id,
                'genre_id' => $genres->where('name', 'Romansa')->first()->id ?? $genres->random()->id,
                'year_published' => 2004,
                'price' => 90000,
                'stock' => 15,
            ],
            [
                'cover_image' => 'https://picsum.photos/200/300',
                'title' => 'Bumi Manusia',
                'author_id' => $authors->where('name', 'Pramoedya Ananta Toer')->first()->id ?? $authors->random()->id,
                'genre_id' => $genres->where('name', 'Sejarah')->first()->id ?? $genres->random()->id,
                'year_published' => 1980,
                'price' => 70000,
                'stock' => 6,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
