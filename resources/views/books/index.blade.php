<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LibraBox - Katalog Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('home') }}"
                            class="font-bold text-2xl text-indigo-600 tracking-tight">LibraBox</a>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 border-indigo-500 text-sm font-medium text-gray-900">
                            Katalog
                        </a>
                    </div>
                </div>
                <div class="flex items-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 hover:text-indigo-600">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-indigo-600 px-3">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="ml-2 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="bg-indigo-600 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold mb-4">Temukan Buku Favoritmu</h1>
            <p class="text-indigo-100 text-lg mb-8">Beli, Sewa, atau Tukar Tambah dengan mudah di LibraBox.</p>

            <form action="{{ route('home') }}" method="GET" class="max-w-2xl mx-auto flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari judul buku atau penulis..."
                    class="w-full px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <button type="submit"
                    class="bg-indigo-800 px-6 py-3 rounded-lg hover:bg-indigo-900 font-semibold transition">Cari</button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar / Filter -->
            <div class="w-full md:w-1/4">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-bold text-lg mb-4">Kategori</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('home') }}"
                                class="block px-3 py-2 rounded-md {{ !request('category') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">Semua
                                Kategori</a>
                        </li>
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('home', ['category' => $category->slug]) }}"
                                    class="block px-3 py-2 rounded-md {{ request('category') == $category->slug ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Book Grid -->
            <div class="w-full md:w-3/4">
                @if($books->isEmpty())
                    <div class="text-center py-12 bg-white rounded-lg shadow-sm">
                        <p class="text-gray-500">Tidak ada buku ditemukan.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($books as $book)
                            <div
                                class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition duration-200 border border-gray-100 flex flex-col h-full">
                                <div class="relative h-64 bg-gray-200">
                                    @if($book->cover_image)
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="flex items-center justify-center h-full text-gray-400">
                                            No Image
                                        </div>
                                    @endif
                                    <div
                                        class="absolute top-2 right-2 bg-white/90 backdrop-blur px-2 py-1 rounded text-xs font-bold text-indigo-600 shadow-sm">
                                        {{ $book->condition == 'new' ? 'Baru' : 'Bekas' }}
                                    </div>
                                </div>
                                <div class="p-5 flex-1 flex flex-col">
                                    <div class="text-xs font-semibold text-indigo-500 mb-1 uppercase tracking-wide">
                                        {{ $book->category->name }}
                                    </div>
                                    <h3 class="font-bold text-lg text-gray-900 leading-snug mb-1 line-clamp-2">
                                        <a href="javascript:void(0)"
                                            onclick="alert('Silakan login terlebih dahulu untuk melihat detail buku.')"
                                            class="hover:text-indigo-600">{{ $book->title }}</a>
                                    </h3>
                                    <p class="text-sm text-gray-500 mb-4">{{ $book->author }}</p>

                                    <div class="mt-auto pt-4 border-t border-gray-100">
                                        <div class="flex justify-between items-end mb-3">
                                            <div>
                                                <span class="text-xs text-gray-500 block">Jual</span>
                                                <span class="font-bold text-gray-900">Rp
                                                    {{ number_format($book->price_sale, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-xs text-gray-500 block">Sewa</span>
                                                <span class="font-semibold text-indigo-600">Rp
                                                    {{ number_format($book->price_rent, 0, ',', '.') }}<span
                                                        class="text-xs font-normal text-gray-400">/hr</span></span>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <button onclick="alert('Silakan login terlebih dahulu untuk membeli buku.')"
                                                class="bg-indigo-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">Beli</button>
                                            <button onclick="alert('Silakan login terlebih dahulu untuk menyewa buku.')"
                                                class="bg-white border border-indigo-600 text-indigo-600 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-50 transition">Sewa</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-8">
                        {{ $books->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2025 LibraBox. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>