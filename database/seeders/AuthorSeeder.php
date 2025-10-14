<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            ['name' => 'Tere Liye', 'biography' => 'Penulis novel terkenal asal Indonesia.'],
            ['name' => 'Andrea Hirata', 'biography' => 'Penulis novel Laskar Pelangi.'],
            ['name' => 'Dee Lestari', 'biography' => 'Penulis seri Supernova dan Filosofi Kopi.'],
            ['name' => 'Habiburrahman El Shirazy', 'biography' => 'Penulis novel Ayat-Ayat Cinta.'],
            ['name' => 'Pramoedya Ananta Toer', 'biography' => 'Sastrawan besar Indonesia.'],
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}
