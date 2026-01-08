<!-- Expiry Alert Widget -->
@php
    use App\Models\Product;
    use Carbon\Carbon;
    
    $expiringProducts = Product::where('expiry_date', '<=', Carbon::now()->addDays(3))
                               ->where('expiry_date', '>=', Carbon::now())
                               ->where('is_active', true)
                               ->orderBy('expiry_date', 'asc')
                               ->get();
@endphp

@if($expiringProducts->count() > 0)
    <div class="bg-red-50 border-l-4 border-red-500 rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-4 flex-1">
                <h3 class="text-lg font-bold text-red-800 mb-3">
                    ⚠️ PERINGATAN KEDALUWARSA ({{ $expiringProducts->count() }} Produk)
                </h3>
                <div class="space-y-3">
                    @foreach($expiringProducts as $product)
                        @php
                            $daysLeft = $product->days_until_expiry;
                            $urgencyColor = $daysLeft <= 1 ? 'red' : ($daysLeft == 2 ? 'orange' : 'yellow');
                        @endphp
                        <div class="bg-white rounded-lg p-4 border border-red-200">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Kategori: {{ $product->category->name ?? 'N/A' }} | 
                                        Stok: <span class="font-semibold">{{ $product->stock }}</span> unit
                                    </p>
                                </div>
                                <div class="text-right ml-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-bold
                                        @if($daysLeft <= 1) bg-red-600 text-white
                                        @elseif($daysLeft == 2) bg-orange-500 text-white
                                        @else bg-yellow-400 text-gray-800
                                        @endif">
                                        @if($daysLeft == 0)
                                            HARI INI!
                                        @elseif($daysLeft == 1)
                                            BESOK
                                        @else
                                            {{ $daysLeft }} HARI LAGI
                                        @endif
                                    </span>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $product->expiry_date->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <p class="text-sm text-red-700 font-medium">
                                    💡 Aksi: Segera jual dengan diskon atau hubungi pelanggan!
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
