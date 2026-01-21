<x-app-layout>
    <!-- Hero Section (Banner Style) -->
    <div
        class="bg-indigo-600 text-white rounded-2xl mx-4 sm:mx-6 lg:mx-8 mb-6 shadow-md relative overflow-hidden h-48 flex items-center">
        <!-- Decorative background elements -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-indigo-500/50 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative z-10 px-6 md:px-12 w-full flex justify-between items-center">
            <div class="max-w-xl">
                <span
                    class="inline-block py-0.5 px-2 rounded-full bg-white/20 backdrop-blur-sm text-[10px] font-bold mb-2 border border-white/20 uppercase tracking-wider">Promo
                    Spesial</span>
                <h1 class="text-2xl md:text-3xl font-bold mb-2 leading-tight">Buku Best Seller Tahun Ini</h1>
                <p class="text-indigo-100 text-sm md:text-base mb-4 max-w-md">Dapatkan diskon spesial untuk penyewaan pertama Anda.</p>
                <a href="#katalog"
                    class="bg-white text-indigo-600 px-4 py-2 rounded-full text-sm font-bold shadow hover:bg-gray-50 transition inline-flex items-center gap-1.5">
                    Lihat Koleksi
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
            <!-- Illustration or Empty Space -->
            <div class="hidden md:block pr-8">
                <!-- Placeholder for illustration -->
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar / Filter (Gramedia Style: Simple List) -->
            <div class="w-full md:w-1/5">
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7"></path>
                        </svg>
                        Kategori
                    </h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('home', ['search' => request('search')]) }}"
                                class="block px-3 py-2 rounded-lg text-sm {{ !request('category') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                                Semua Kategori
                            </a>
                        </li>
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('home', ['category' => $category->slug, 'search' => request('search')]) }}"
                                    class="block px-3 py-2 rounded-lg text-sm {{ request('category') == $category->slug ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Book Grid (Gramedia Style) -->
            <div class="w-full md:w-4/5">
                @if($books->isEmpty())
                    <!-- Empty State -->
                    <div class="text-center py-12 bg-white rounded-lg shadow-sm border border-dashed border-gray-300">
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada buku ditemukan</h3>
                        <p class="mt-1 text-sm text-gray-500">Coba ubah kata kunci pencarian atau filter kategori.</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                        @foreach($books as $book)
                            <div
                                class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300 flex flex-col h-full relative">
                                <!-- Badge -->
                                <div class="absolute top-2 left-2 z-10">
                                    <span
                                        class="px-2 py-1 bg-{{ $book->condition == 'new' ? 'green' : 'yellow' }}-100 text-{{ $book->condition == 'new' ? 'green' : 'yellow' }}-800 text-[10px] uppercase font-bold rounded-md tracking-wide">
                                        {{ $book->condition == 'new' ? 'Baru' : 'Bekas' }}
                                    </span>
                                </div>

                                <!-- Wishlist (Visual Only) -->
                                <button
                                    class="absolute top-2 right-2 z-10 p-1.5 bg-white/80 backdrop-blur rounded-full text-gray-400 hover:text-red-500 shadow-sm transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                        </path>
                                    </svg>
                                </button>

                                <!-- Cover Image -->
                                <a href="{{ route('books.show', $book) }}"
                                    class="block relative aspect-[2/3] w-full bg-gray-50 overflow-hidden">
                                    @if($book->cover_image)
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                            class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="flex items-center justify-center h-full text-gray-300 text-xs">No Cover</div>
                                    @endif
                                </a>

                                <!-- Content -->
                                <div class="p-4 flex-1 flex flex-col">
                                    <!-- Author -->
                                    <p class="text-xs text-gray-500 mb-1 truncate">{{ $book->author }}</p>

                                    <!-- Title -->
                                    <h3 class="font-bold text-gray-900 text-sm leading-tight mb-2 line-clamp-2 min-h-[2.5em]">
                                        <a href="{{ route('books.show', $book) }}" class="hover:text-indigo-600 transition">
                                            {{ $book->title }}
                                        </a>
                                    </h3>

                                    <!-- Price Section -->
                                    <div class="mt-auto pt-3 border-t border-dashed border-gray-100">
                                        <!-- Sale Price -->
                                        <div>
                                            <p class="text-xs text-gray-400">Harga Beli</p>
                                            <p class="font-bold text-base text-gray-900">Rp
                                                {{ number_format($book->price_sale, 0, ',', '.') }}</p>
                                        </div>

                                        <!-- Rent Price Highlight -->
                                        <div class="mt-2 flex items-center justify-between">
                                            <div>
                                                <p class="text-xs text-gray-400">Sewa/Hari</p>
                                                <p class="font-bold text-sm text-indigo-600">Rp
                                                    {{ number_format($book->price_rent, 0, ',', '.') }}</p>
                                            </div>
                                            <!-- Action Button (Small) -->
                                            <a href="{{ route('books.show', $book) }}"
                                                class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition group-hover:shadow-md">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>