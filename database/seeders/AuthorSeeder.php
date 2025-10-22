<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'photo' => 'https://picsum.photos/200/300',
                'name' => 'Tere Liye',
                'biography' => 'Penulis novel terkenal asal Indonesia.'
            ],
            [
                'photo' => 'https://picsum.photos/200/300',
                'name' => 'Andrea Hirata',
                'biography' => 'Penulis novel Laskar Pelangi.'
            ],
            [
                'photo' => 'https://picsum.photos/200/300',
                'name' => 'Dee Lestari',
                'biography' => 'Penulis seri Supernova dan Filosofi Kopi.'
            ],
            [
                'photo' => 'https://picsum.photos/200/300',
                'name' => 'Habiburrahman El Shirazy',
                'biography' => 'Penulis novel Ayat-Ayat Cinta.'
            ],
            [
                'photo' => 'https://picsum.photos/200/300',
                'name' => 'Pramoedya Ananta Toer',
                'biography' => 'Sastrawan besar Indonesia.'
            ],
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}
