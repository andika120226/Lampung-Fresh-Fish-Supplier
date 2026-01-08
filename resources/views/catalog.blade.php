@extends('layouts.app')

@section('title', 'Katalog Produk - Lampung Fresh Fish Supplier')

@section('content')
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">Katalog Produk Ikan Segar</h1>
            <p class="text-blue-100 text-lg">Pilihan ikan segar berkualitas premium dari Lampung</p>
        </div>
    </div>

    <!-- Catalog Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Filter Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="grid md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option>Semua Kategori</option>
                        <option>Ikan Laut</option>
                        <option>Ikan Air Tawar</option>
                        <option>Seafood</option>
                        <option>Olahan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
                    <select class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option>Semua Harga</option>
                        <option>< Rp 50.000</option>
                        <option>Rp 50.000 - Rp 100.000</option>
                        <option>> Rp 100.000</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                    <select class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option>Semua</option>
                        <option>Tersedia</option>
                        <option>Pre-order</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                    <select class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option>Terbaru</option>
                        <option>Harga Terendah</option>
                        <option>Harga Tertinggi</option>
                        <option>Nama A-Z</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid md:grid-cols-4 gap-6">
            <!-- Sample Product Card -->
            @for ($i = 1; $i <= 12; $i++)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x200" alt="Produk {{ $i }}" class="w-full h-48 object-cover">
                    <span class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                        Tersedia
                    </span>
                </div>
                <div class="p-4">
                    <div class="text-xs text-blue-600 font-semibold mb-1">Ikan Laut</div>
                    <h3 class="font-bold text-lg text-gray-800 mb-2">Ikan Segar {{ $i }}</h3>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-2xl font-bold text-blue-600">Rp {{ number_format(50000 + ($i * 10000), 0, ',', '.') }}</span>
                        <span class="text-sm text-gray-500">/kg</span>
                    </div>
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        + Keranjang
                    </button>
                </div>
            </div>
            @endfor
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            <nav class="flex space-x-2">
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Previous
                </button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">1</button>
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">2</button>
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">3</button>
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Next
                </button>
            </nav>
        </div>
    </div>
@endsection
