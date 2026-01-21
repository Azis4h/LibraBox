<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajukan Tukar Tambah') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('tradein.store') }}" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf

                        <!-- Judul Buku -->
                        <div>
                            <label for="book_title" class="block text-sm font-medium text-gray-700">Judul Buku</label>
                            <input type="text" name="book_title" id="book_title" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <!-- Penulis -->
                        <div>
                            <label for="book_author" class="block text-sm font-medium text-gray-700">Penulis</label>
                            <input type="text" name="book_author" id="book_author" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <!-- Deskripsi Kondisi -->
                        <div>
                            <label for="description_condition" class="block text-sm font-medium text-gray-700">Kondisi
                                Buku</label>
                            <textarea name="description_condition" id="description_condition" rows="3" required
                                placeholder="Jelaskan kondisi fisik buku (misal: mulus, ada cobetan, halaman lengkap)"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                        </div>

                        <!-- Harga Pengajuan -->
                        <div>
                            <label for="proposed_price" class="block text-sm font-medium text-gray-700">Harga Pengajuan
                                (Rp)</label>
                            <input type="number" name="proposed_price" id="proposed_price" required min="0" step="1000"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <!-- Upload Foto -->
                        <div>
                            <label for="image_file" class="block text-sm font-medium text-gray-700">Foto Buku</label>
                            <input type="file" name="image_file" id="image_file" required accept="image/*"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>

                        <div class="flex justify-end">
                            <a href="{{ route('tradein.index') }}"
                                class="text-gray-600 hover:text-gray-900 px-4 py-2 mr-2">Batal</a>
                            <button type="submit"
                                class="bg-indigo-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>