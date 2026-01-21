<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dasbor Member') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Welcome Section -->
            <div class="bg-indigo-600 rounded-lg shadow-lg overflow-hidden text-white">
                <div class="p-8 md:flex items-center justify-between">
                    <div>
                        <h3 class="text-3xl font-bold mb-2">Halo, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-indigo-100">Selamat datang kembali di LibraBox. Mau baca apa hari ini?</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('home') }}" class="bg-white text-indigo-600 px-6 py-2 rounded-full font-bold shadow hover:bg-gray-100 transition">
                            Cari Buku Baru
                        </a>
                    </div>
                </div>
            </div>

            <!-- Active Rentals Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        Peminjaman Aktif
                    </h3>

                    @if($activeRentals->isEmpty())
                        <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                            <p>Belum ada buku yang sedang dipinjam.</p>
                            <a href="{{ route('home') }}" class="text-indigo-600 hover:underline mt-2 inline-block">Mulai meminjam buku</a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($activeRentals as $transaction)
                                @foreach($transaction->items as $item)
                                    <div class="flex bg-white border border-gray-200 rounded-lg p-4 shadow-sm hover:shadow-md transition">
                                        <div class="flex-shrink-0 w-16 h-24 bg-gray-200 rounded overflow-hidden">
                                            @if($item->book->cover_image)
                                                <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="flex items-center justify-center h-full text-xs text-gray-500">No Cover</div>
                                            @endif
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <h4 class="font-bold text-gray-800">{{ $item->book->title }}</h4>
                                            <p class="text-sm text-gray-600">{{ $item->book->author }}</p>
                                            <div class="mt-2 text-xs text-gray-500">
                                                <span class="block">Dipinjam: {{ $transaction->created_at->format('d M Y') }}</span>
                                                <span class="block text-red-500">Jatuh Tempo: {{ \Carbon\Carbon::parse($transaction->due_date)->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recommended Books -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-4">Rekomendasi Untukmu</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach($recommendedBooks as $book)
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden border border-gray-100">
                        <div class="aspect-[2/3] bg-gray-200 relative">
                             @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" class="absolute inset-0 w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="p-3">
                            <h4 class="font-bold text-sm text-gray-800 truncate" title="{{ $book->title }}">{{ $book->title }}</h4>
                            <p class="text-xs text-gray-500 truncate">{{ $book->author }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>