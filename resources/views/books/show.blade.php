<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row gap-8">
                        <!-- Book Image -->
                        <div class="w-full md:w-1/3">
                            <div class="aspect-[2/3] bg-gray-200 rounded-lg overflow-hidden shadow-md relative">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full text-gray-400">
                                        No Image
                                    </div>
                                @endif
                                <div
                                    class="absolute top-4 right-4 bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-sm font-bold shadow">
                                    {{ $book->condition == 'new' ? 'Baru' : 'Bekas' }}
                                </div>
                            </div>
                        </div>

                        <!-- Book Details -->
                        <div class="w-full md:w-2/3">
                            <div class="mb-6">
                                <span
                                    class="text-indigo-600 font-semibold tracking-wide uppercase text-sm">{{ $book->category->name }}</span>
                                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
                                <p class="text-xl text-gray-600 mb-4">Penulis: {{ $book->author }}</p>

                                <div
                                    class="grid grid-cols-2 gap-4 text-sm text-gray-500 mb-6 border-y border-gray-100 py-4">
                                    <div>
                                        <span class="block font-medium text-gray-900">Penerbit</span>
                                        {{ $book->publisher }}
                                    </div>
                                    <div>
                                        <span class="block font-medium text-gray-900">ISBN</span>
                                        {{ $book->isbn }}
                                    </div>
                                    <div>
                                        <span class="block font-medium text-gray-900">Stok</span>
                                        {{ $book->stock }} Eksemplar
                                    </div>
                                    <div>
                                        <span class="block font-medium text-gray-900">Terbit</span>
                                        {{ $book->created_at->format('d M Y') }}
                                    </div>
                                </div>

                                <h3 class="font-bold text-gray-900 mb-2">Sinopsis</h3>
                                <p class="text-gray-700 leading-relaxed mb-8">
                                    {{ $book->description }}
                                </p>

                                <!-- Action Buttons -->
                                @auth
                                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                                        <h3 class="font-bold text-lg mb-4">Pilihan Transaksi</h3>

                                        @if($book->stock > 0)
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <!-- Buy Form -->
                                                <form action="{{ route('transaction.checkout', $book) }}" method="POST"
                                                    class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm hover:border-indigo-300 transition">
                                                    @csrf
                                                    <input type="hidden" name="type" value="sale">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="text-sm text-gray-500 mb-1">Harga Beli</div>
                                                    <div class="text-2xl font-bold text-gray-900 mb-4">Rp
                                                        {{ number_format($book->price_sale, 0, ',', '.') }}</div>

                                                    <button type="submit"
                                                        class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition"
                                                        onclick="return confirm('Beli buku ini?')">
                                                        Beli Sekarang
                                                    </button>
                                                </form>

                                                <!-- Rent Form -->
                                                <form action="{{ route('transaction.checkout', $book) }}" method="POST"
                                                    class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm hover:border-indigo-300 transition">
                                                    @csrf
                                                    <input type="hidden" name="type" value="rent">
                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="text-sm text-gray-500 mb-1">Harga Sewa / Hari</div>
                                                    <div class="text-2xl font-bold text-gray-900 mb-2">Rp
                                                        {{ number_format($book->price_rent, 0, ',', '.') }}</div>

                                                    <div class="flex items-center gap-2 mb-4">
                                                        <label class="text-sm text-gray-600">Durasi:</label>
                                                        <input type="number" name="duration" value="3" min="1" max="14"
                                                            class="w-16 px-2 py-1 border rounded text-center text-sm">
                                                        <span class="text-sm text-gray-600">Hari</span>
                                                    </div>

                                                    <button type="submit"
                                                        class="w-full bg-white border border-indigo-600 text-indigo-600 py-2 rounded-lg font-semibold hover:bg-indigo-50 transition"
                                                        onclick="return confirm('Sewa buku ini?')">
                                                        Sewa Buku
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg text-center font-medium">
                                                Stok Habis
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="bg-blue-50 text-blue-800 p-4 rounded-lg text-center">
                                        Silakan <a href="{{ route('login') }}" class="font-bold underline">Masuk</a> atau <a
                                            href="{{ route('register') }}" class="font-bold underline">Daftar</a> untuk
                                        membeli atau menyewa buku ini.
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>