<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Pilih Tema
        $theme = $this->faker->randomElement(['nature', 'city', 'tech', 'food', 'history']);

        // 2. Tentukan Kata Kunci Judul Berdasarkan Tema
        $titles = [];
        if ($theme === 'nature') {
            $titles = ['Rahasia Hutan Larangan', 'Petualangan di Gunung Kabut', 'Bisikan Alam Semesta', 'Lembah Hijau yang Hilang', 'Samudra Biru Tak Bertepi', 'Ekspedisi Rimba'];
        } elseif ($theme === 'city') {
            $titles = ['Langit Senja Jakarta', 'Misteri Kota Metropolis', 'Gadis di Sudut Kota', 'Jejak Beton dan Kaca', 'Lampu Kota yang Tak Pernah Padam', 'Intrik Gedung Pencakar Langit'];
        } elseif ($theme === 'tech') {
            $titles = ['Algoritma Kehidupan', 'Masa Depan AI', 'Kode Rahasia Hacker', 'Revolusi Robotik', 'Dunia Virtual yang Nyata', 'Sistem Tanpa Celah'];
        } elseif ($theme === 'food') {
            $titles = ['Resep Rahasia Nenek', 'Filosofi Secangkir Kopi', 'Perjalanan Rasa Nusantara', 'Kisah di Balik Dapur', 'Bumbu Cinta dan Rindu', 'Manisnya Hidup'];
        } elseif ($theme === 'history') {
            $titles = ['Sejarah Kerajaan Majapahit', 'Prasasti yang Terlupakan', 'Legenda Tanah Jawa', 'Jejak Leluhur Nusantara', 'Misteri Candi Tua', 'Hikayat Perang Besar'];
        }

        // 3. Pilih Judul Acak dari Tema
        $title = $this->faker->randomElement($titles);

        // 4. Pilih Gambar yang Sesuai Tema
        $coverImage = "books/{$theme}.jpg";

        $priceBase = $this->faker->numberBetween(50, 500) * 1000;

        return [
            'title' => $title,
            'author' => $this->faker->name(),
            'publisher' => $this->faker->company(),
            'isbn' => $this->faker->isbn13(),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'description' => $this->faker->paragraph(3),
            'cover_image' => $coverImage,
            'stock' => $this->faker->numberBetween(1, 50),
            'price_sale' => $priceBase,
            'price_rent' => $priceBase * 0.05,
            'condition' => $this->faker->randomElement(['new', 'used']),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => now(),
        ];
    }
}
