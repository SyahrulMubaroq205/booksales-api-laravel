<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            [
                'name' => 'Fiksi',
                'description' => 'Cerita yang dibuat berdasarkan imajinasi.'
            ],
            [
                'name' => 'Romansa',
                'description' => 'Cerita tentang cinta dan hubungan emosional.'
            ],
            [
                'name' => 'Motivasi',
                'description' => 'Buku yang memberi inspirasi dan semangat hidup.'
            ],
            [
                'name' => 'Petualangan',
                'description' => 'Cerita penuh aksi dan perjalanan seru.'
            ],
            [
                'name' => 'Sejarah',
                'description' => 'Buku yang menceritakan peristiwa masa lalu.'
            ],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}
