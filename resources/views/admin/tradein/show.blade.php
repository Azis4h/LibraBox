<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pengajuan Tukar Tambah') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            @if($tradeInRequest->images)
                                <img src="{{ asset('storage/' . $tradeInRequest->images) }}" alt="Foto Buku"
                                    class="w-full rounded-lg shadow-md mb-4">
                            @else
                                <div
                                    class="bg-gray-200 h-64 flex items-center justify-center rounded-lg shadow-md mb-4 text-gray-500">
                                    Tidak ada foto
                                </div>
                            @endif

                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h3 class="font-bold text-lg mb-2">Data Pemohon</h3>
                                <p><span class="font-semibold">Nama:</span>
                                    {{ $tradeInRequest->user->name ?? 'Pengguna Terhapus' }}</p>
                                <p><span class="font-semibold">Email:</span> {{ $tradeInRequest->user->email ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-2xl font-bold mb-4">{{ $tradeInRequest->book_title }}</h3>
                            <div class="space-y-3">
                                <p><span class="font-semibold">Penulis:</span> {{ $tradeInRequest->book_author }}</p>
                                <p><span class="font-semibold">Kondisi:</span></p>
                                <p class="bg-gray-50 p-3 rounded text-sm">{{ $tradeInRequest->description_condition }}
                                </p>
                                <p class="text-lg"><span class="font-semibold">Harga Diajukan:</span> Rp
                                    {{ number_format($tradeInRequest->proposed_price, 0, ',', '.') }}
                                </p>
                                <p><span class="font-semibold">Status Saat Ini:</span>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $tradeInRequest->status === 'approved' ? 'bg-green-100 text-green-800' :
    ($tradeInRequest->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ ucfirst($tradeInRequest->status) }}
                                    </span>
                                </p>
                            </div>

                            @if($tradeInRequest->status === 'pending')
                                <hr class="my-6">
                                <h4 class="text-lg font-bold mb-4">Proses Pengajuan</h4>

                                <form action="{{ route('admin.tradein.update', $tradeInRequest->id) }}" method="POST"
                                    class="space-y-4">
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <label for="admin_verified_price"
                                            class="block text-sm font-medium text-gray-700">Harga Terverifikasi (Rp)</label>
                                        <input type="number" name="admin_verified_price" id="admin_verified_price"
                                            value="{{ $tradeInRequest->proposed_price }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <p class="text-xs text-gray-500 mt-1">Anda bisa menyesuaikan harga jika kondisi
                                            fisik tidak sesuai deskripsi.</p>
                                    </div>

                                    <div class="flex space-x-3">
                                        <button type="submit" name="status" value="approved"
                                            class="flex-1 bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700">
                                            Setujui
                                        </button>
                                        <button type="submit" name="status" value="rejected"
                                            class="flex-1 bg-red-600 text-white font-bold py-2 px-4 rounded hover:bg-red-700">
                                            Tolak
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="mt-6 p-4 bg-gray-100 rounded text-center">
                                    Pengajuan ini sudah diproses.
                                    @if($tradeInRequest->status === 'approved')
                                        <div class="mt-2 font-bold text-green-700">Disetujui dengan harga Rp
                                            {{ number_format($tradeInRequest->admin_verified_price, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>