<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Novel & Sastra', 'slug' => 'novel-sastra', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Buku Pelajaran', 'slug' => 'buku-pelajaran', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Komik & Grafis', 'slug' => 'komik-grafis', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bisnis & Ekonomi', 'slug' => 'bisnis-ekonomi', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Teknologi & Komputer', 'slug' => 'teknologi-komputer', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pengembangan Diri', 'slug' => 'pengembangan-diri', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('categories')->insert($categories);
    }
}
