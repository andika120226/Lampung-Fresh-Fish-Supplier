@extends('layouts.app')

@section('title', 'Keranjang Belanja - Lampung Fresh Fish Supplier')

@section('content')
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">Keranjang Belanja</h1>
            <p class="text-blue-100 text-lg">Kelola pesanan Anda</p>
        </div>
    </div>

    <!-- Cart Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Produk dalam Keranjang</h2>
                    
                    <!-- Cart Item -->
                    @for ($i = 1; $i <= 3; $i++)
                    <div class="flex items-center border-b border-gray-200 py-4 last:border-b-0">
                        <img src="https://via.placeholder.com/100" alt="Product" class="w-24 h-24 object-cover rounded-lg">
                        
                        <div class="flex-1 ml-4">
                            <h3 class="font-bold text-lg text-gray-800">Ikan Segar {{ $i }}</h3>
                            <p class="text-sm text-gray-500">Kategori: Ikan Laut</p>
                            <p class="text-blue-600 font-bold mt-1">Rp {{ number_format(50000 + ($i * 10000), 0, ',', '.') }} /kg</p>
                        </div>

                        <div class="flex items-center space-x-3">
                            <button class="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300 transition">-</button>
                            <span class="font-bold text-lg">{{ $i }}</span>
                            <button class="w-8 h-8 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">+</button>
                        </div>

                        <div class="ml-6">
                            <p class="font-bold text-lg text-gray-800">Rp {{ number_format((50000 + ($i * 10000)) * $i, 0, ',', '.') }}</p>
                            <button class="text-red-500 text-sm hover:text-red-700 mt-1">Hapus</button>
                        </div>
                    </div>
                    @endfor
                </div>

                <!-- Shopping Tips -->
                <div class="bg-blue-50 rounded-lg p-6 border-l-4 border-blue-600">
                    <h3 class="font-bold text-lg text-gray-800 mb-3">💡 Tips Belanja</h3>
                    <ul class="space-y-2 text-gray-600 text-sm">
                        <li>• Minimal pembelian Rp 100.000 untuk gratis ongkir area Bandar Lampung</li>
                        <li>• Ikan akan dikirim dalam kondisi segar dengan cold box</li>
                        <li>• Pesanan sebelum jam 12 siang akan dikirim di hari yang sama</li>
                    </ul>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal (3 item)</span>
                            <span class="font-semibold">Rp 240.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ongkir</span>
                            <span class="font-semibold">Rp 15.000</span>
                        </div>
                        <div class="flex justify-between text-green-600">
                            <span>Diskon</span>
                            <span class="font-semibold">- Rp 25.000</span>
                        </div>
                        <div class="border-t pt-3 mt-3">
                            <div class="flex justify-between text-lg">
                                <span class="font-bold text-gray-800">Total</span>
                                <span class="font-bold text-blue-600">Rp 230.000</span>
                            </div>
                        </div>
                    </div>

                    <!-- Voucher Input -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kode Voucher</label>
                        <div class="flex space-x-2">
                            <input type="text" class="flex-1 border border-gray-300 rounded-lg px-4 py-2" placeholder="Masukkan kode">
                            <button class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg font-semibold transition">
                                Apply
                            </button>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg mb-3">
                        Lanjut ke Pembayaran
                    </button>

                    <a href="{{ url('/catalog') }}" class="block text-center text-blue-600 hover:text-blue-700 font-semibold">
                        ← Lanjut Belanja
                    </a>
                </div>

                <!-- Payment Methods -->
                <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                    <h3 class="font-bold text-gray-800 mb-3">Metode Pembayaran</h3>
                    <div class="grid grid-cols-3 gap-2">
                        <img src="https://via.placeholder.com/60x30?text=BCA" alt="BCA" class="border rounded p-1">
                        <img src="https://via.placeholder.com/60x30?text=BRI" alt="BRI" class="border rounded p-1">
                        <img src="https://via.placeholder.com/60x30?text=Mandiri" alt="Mandiri" class="border rounded p-1">
                        <img src="https://via.placeholder.com/60x30?text=OVO" alt="OVO" class="border rounded p-1">
                        <img src="https://via.placeholder.com/60x30?text=GoPay" alt="GoPay" class="border rounded p-1">
                        <img src="https://via.placeholder.com/60x30?text=Dana" alt="Dana" class="border rounded p-1">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
