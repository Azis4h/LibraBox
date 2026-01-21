<x-admin-layout>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-bold mb-6 text-gray-800">Selamat Datang, Admin!</h3>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div
                            class="bg-blue-50 border border-blue-100 p-6 rounded-xl shadow-sm flex items-center justify-between">
                            <div>
                                <div class="text-blue-600 font-semibold mb-1">Total Buku</div>
                                <div class="text-3xl font-bold text-gray-900">{{ $totalBooks }}</div>
                            </div>
                            <div class="p-3 bg-blue-100 rounded-lg text-blue-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div
                            class="bg-green-50 border border-green-100 p-6 rounded-xl shadow-sm flex items-center justify-between">
                            <div>
                                <div class="text-green-600 font-semibold mb-1">Transaksi Jual</div>
                                <div class="text-3xl font-bold text-gray-900">{{ $transactions }}</div>
                            </div>
                            <div class="p-3 bg-green-100 rounded-lg text-green-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div
                            class="bg-purple-50 border border-purple-100 p-6 rounded-xl shadow-sm flex items-center justify-between">
                            <div>
                                <div class="text-purple-600 font-semibold mb-1">Sewa Aktif</div>
                                <div class="text-3xl font-bold text-gray-900">{{ $activeRentals }}</div>
                            </div>
                            <div class="p-3 bg-purple-100 rounded-lg text-purple-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-8">
                        <h3 class="text-lg font-bold mb-4 text-gray-800">Menu Cepat</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <a href="{{ route('admin.books.create') }}"
                                class="group block p-6 bg-white border border-gray-200 rounded-xl hover:border-indigo-400 hover:shadow-md transition">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="p-3 bg-indigo-100 text-indigo-600 rounded-lg group-hover:bg-indigo-600 group-hover:text-white transition">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Tambah Buku</h4>
                                        <p class="text-sm text-gray-500">Input buku baru ke katalog</p>
                                    </div>
                                </div>
                            </a>

                            <a href="{{ route('admin.books.index') }}"
                                class="group block p-6 bg-white border border-gray-200 rounded-xl hover:border-indigo-400 hover:shadow-md transition">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="p-3 bg-indigo-100 text-indigo-600 rounded-lg group-hover:bg-indigo-600 group-hover:text-white transition">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Kelola Buku</h4>
                                        <p class="text-sm text-gray-500">Edit atau hapus buku</p>
                                    </div>
                                </div>
                            </a>

                            <a href="{{ route('admin.tradein.index') }}"
                                class="group block p-6 bg-white border border-gray-200 rounded-xl hover:border-indigo-400 hover:shadow-md transition">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="p-3 bg-indigo-100 text-indigo-600 rounded-lg group-hover:bg-indigo-600 group-hover:text-white transition">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Tukar Tambah</h4>
                                        <p class="text-sm text-gray-500">Cek pengajuan member</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Books Table -->
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">5 Buku Terbaru</h3>
                            <a href="{{ route('admin.books.index') }}"
                                class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">Lihat Semua</a>
                        </div>
                        <div class="overflow-x-auto border border-gray-100 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Judul</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Kategori</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Stok</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($recentBooks as $book)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    @if($book->cover_image)
                                                        <img class="h-8 w-8 rounded object-cover mr-3"
                                                            src="{{ asset('storage/' . $book->cover_image) }}">
                                                    @endif
                                                    <span
                                                        class="text-sm font-medium text-gray-900">{{ $book->title }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                                    {{ $book->category->name }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $book->stock }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-4 text-center text-gray-500 text-sm">Belum ada
                                                buku.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
</x-admin-layout>