<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan folder books ada
        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists('books')) {
            \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('books');
        }

        // Ambil ID Kategori
        $catNovel = Category::where('slug', 'novel-sastra')->first()->id ?? 1;
        $catPelajaran = Category::where('slug', 'buku-pelajaran')->first()->id ?? 1;
        $catKomik = Category::where('slug', 'komik-grafis')->first()->id ?? 1;
        $catBisnis = Category::where('slug', 'bisnis-ekonomi')->first()->id ?? 1;
        $catTekno = Category::where('slug', 'teknologi-komputer')->first()->id ?? 1;
        $catSelfDev = Category::where('slug', 'pengembangan-diri')->first()->id ?? 1;

        // --- 1. KOMIK & GRAFIS (International Anime & Manga) ---
        // Menggunakan cover yang ada (e.g., conan) sebagai placeholder jika belum ada
        $books = [
            // User Requested
            [
                'title' => 'Detektif Conan 99',
                'author' => 'Aoyama Gosho',
                'isbn' => '9786230026998',
                'cat' => $catKomik,
                'desc' => 'Volume ke-99 dari seri manga detektif legendaris.',
                'img' => 'books/conan-99.jpg',
                'stock' => 12,
                'price' => 30000
            ],
            // International Anime
            [
                'title' => 'One Piece Vol. 100',
                'author' => 'Eiichiro Oda',
                'isbn' => '9781974725961',
                'cat' => $catKomik,
                'desc' => 'Petualangan Luffy mendekati puncaknya di Wano Kuni. Bajak laut Topi Jerami vs Kaido!',
                'img' => 'books/conan-99.jpg', // Placeholder
                'stock' => 25,
                'price' => 45000
            ],
            [
                'title' => 'Naruto Shipudden: The Last',
                'author' => 'Masashi Kishimoto',
                'isbn' => '9781421584982',
                'cat' => $catKomik,
                'desc' => 'Kisah terakhir Naruto sebelum menjadi Hokage. Pertempuran demi cinta dan perdamaian.',
                'img' => 'books/conan-99.jpg', // Placeholder
                'stock' => 18,
                'price' => 40000
            ],
            [
                'title' => 'Attack on Titan: The Final Season',
                'author' => 'Hajime Isayama',
                'isbn' => '9781632369024',
                'cat' => $catKomik,
                'desc' => 'Pertarungan umat manusia melawan Titan mencapai babak akhir yang mengejutkan.',
                'img' => 'books/conan-99.jpg', // Placeholder
                'stock' => 30,
                'price' => 50000
            ],
            [
                'title' => 'Dragon Ball Super',
                'author' => 'Akira Toriyama',
                'isbn' => '9781421592543',
                'cat' => $catKomik,
                'desc' => 'Goku dan Vegeta menghadapi musuh-musuh baru dari alam semesta lain.',
                'img' => 'books/conan-99.jpg', // Placeholder
                'stock' => 15,
                'price' => 35000
            ],
            [
                'title' => 'Jujutsu Kaisen',
                'author' => 'Gege Akutami',
                'isbn' => '9781974710027',
                'cat' => $catKomik,
                'desc' => 'Yuji Itadori bergabung dengan organisasi penyihir untuk melawan kutukan.',
                'img' => 'books/conan-99.jpg', // Placeholder
                'stock' => 22,
                'price' => 42000
            ],

            // --- 2. NOVEL & SASTRA ---
            [
                'title' => 'Aku Tak Membenci Hujan',
                'author' => 'Sri Puji Hartini',
                'isbn' => '9786020633176',
                'cat' => $catNovel,
                'desc' => 'Novel tentang pencarian jati diri dan perdamaian dengan masa lalu.',
                'img' => 'books/aku-tak-membenci-hujan.jpg',
                'stock' => 10,
                'price' => 95000
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'isbn' => '9789793062792',
                'cat' => $catNovel,
                'desc' => 'Kisah perjuangan anak-anak Belitong mengejar mimpi.',
                'img' => 'books/aku-tak-membenci-hujan.jpg', // Placeholder
                'stock' => 20,
                'price' => 85000
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'isbn' => '9789799731238',
                'cat' => $catNovel,
                'desc' => 'Roman sejarah pergerakan nasional di awal abad 20.',
                'img' => 'books/aku-tak-membenci-hujan.jpg', // Placeholder
                'stock' => 12,
                'price' => 110000
            ],

            // --- 3. BISNIS & EKONOMI ---
            [
                'title' => 'Belajar Goblok dari Bob Sadino',
                'author' => 'Dodi Mawardi',
                'isbn' => '9786020498768',
                'cat' => $catBisnis,
                'desc' => 'Kisah inspiratif dan filosofi bisnis Bob Sadino.',
                'img' => 'books/bob-sadino.jpg',
                'stock' => 8,
                'price' => 75000
            ],
            [
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert T. Kiyosaki',
                'isbn' => '9781612680194',
                'cat' => $catBisnis,
                'desc' => 'Pelajaran tentang uang yang tidak diajarkan di sekolah.',
                'img' => 'books/bob-sadino.jpg', // Placeholder
                'stock' => 25,
                'price' => 90000
            ],

            // --- 4. TEKNOLOGI ---
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'cat' => $catTekno,
                'desc' => 'Panduan menulis kode bersih dan maintainable.',
                'img' => 'books/clean-code.jpg',
                'stock' => 5,
                'price' => 450000
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andy Hunt',
                'isbn' => '9780201616224',
                'cat' => $catTekno,
                'desc' => 'Perjalanan menuju penguasaan pengembangan perangkat lunak.',
                'img' => 'books/clean-code.jpg', // Placeholder
                'stock' => 7,
                'price' => 350000
            ],

            // --- 5. PENGEMBANGAN DIRI ---
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'isbn' => '9780735211292',
                'cat' => $catSelfDev,
                'desc' => 'Perubahan kecil yang memberikan hasil luar biasa.',
                'img' => 'books/atomic-habits.jpg',
                'stock' => 15,
                'price' => 120000
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'isbn' => '9786024125189',
                'cat' => $catSelfDev,
                'desc' => 'Penerapan stoisisme dalam kehidupan sehari-hari.',
                'img' => 'books/atomic-habits.jpg', // Placeholder
                'stock' => 30,
                'price' => 98000
            ],

            // --- 6. BUKU PELAJARAN ---
            [
                'title' => 'Matematika Dasar Universitas',
                'author' => 'Tim Dosen',
                'isbn' => '9789791234567',
                'cat' => $catPelajaran,
                'desc' => 'Buku pegangan wajib untuk mahasiswa tingkat awal.',
                'img' => null,
                'stock' => 50,
                'price' => 60000
            ],
        ];

        foreach ($books as $index => $book) {
            Book::create([
                'title' => $book['title'],
                'author' => $book['author'],
                'publisher' => 'Penerbit ' . ($index % 2 == 0 ? 'Utama' : 'Sejahtera'),
                'isbn' => $book['isbn'],
                'category_id' => $book['cat'],
                'description' => $book['desc'],
                'cover_image' => $book['img'],
                'stock' => $book['stock'],
                'price_sale' => $book['price'],
                'price_rent' => $book['price'] * 0.05,
                'condition' => 'new',
            ]);
        }
    }
}
