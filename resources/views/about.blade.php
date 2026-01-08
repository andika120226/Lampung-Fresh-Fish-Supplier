@extends('layouts.app')

@section('title', 'Tentang Kami - Lampung Fresh Fish Supplier')

@section('content')
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">Tentang Kami</h1>
            <p class="text-blue-100 text-lg">Supplier Ikan Segar Terpercaya dari Lampung</p>
        </div>
    </div>

    <!-- About Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Company Story -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Cerita Kami</h2>
                    <p class="text-gray-600 mb-4">
                        Lampung Fresh Fish Supplier adalah perusahaan yang berkomitmen untuk menyediakan ikan segar berkualitas premium langsung dari perairan Lampung. Dengan pengalaman lebih dari 10 tahun, kami telah melayani ribuan pelanggan di seluruh Indonesia.
                    </p>
                    <p class="text-gray-600 mb-4">
                        Kami bekerja sama langsung dengan nelayan lokal untuk memastikan setiap ikan yang kami jual adalah hasil tangkapan terbaik dan diproses dengan standar kebersihan yang tinggi.
                    </p>
                    <p class="text-gray-600">
                        Kepuasan pelanggan adalah prioritas utama kami. Setiap ikan dipilih dengan teliti dan dikemas dengan sistem cold chain yang menjaga kesegaran hingga sampai ke tangan Anda.
                    </p>
                </div>
                <div>
                    <img src="https://via.placeholder.com/500x400" alt="About Us" class="rounded-lg shadow-lg">
                </div>
            </div>
        </div>

        <!-- Our Values -->
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Nilai-Nilai Kami</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-600">
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 100-2H6a4 4 0 014 4v9a2 2 0 01-2 2H4a2 2 0 01-2-2V7a1 1 0 100 2h1V5z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Kualitas Premium</h3>
                    <p class="text-gray-600">Hanya ikan berkualitas terbaik yang kami jual kepada pelanggan.</p>
                </div>

                <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-600">
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Terpercaya</h3>
                    <p class="text-gray-600">Ribuan pelanggan telah mempercayai kami untuk kebutuhan ikan segar mereka.</p>
                </div>

                <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-600">
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Pelayanan Terbaik</h3>
                    <p class="text-gray-600">Tim kami siap melayani Anda dengan ramah dan profesional.</p>
                </div>
            </div>
        </div>

        <!-- Our Team -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Tim Kami</h2>
            <div class="grid md:grid-cols-4 gap-6">
                @for ($i = 1; $i <= 4; $i++)
                <div class="text-center">
                    <div class="w-32 h-32 bg-gray-300 rounded-full mx-auto mb-4"></div>
                    <h3 class="font-bold text-lg text-gray-800">Team Member {{ $i }}</h3>
                    <p class="text-blue-600">Position</p>
                </div>
                @endfor
            </div>
        </div>
    </div>
@endsection
