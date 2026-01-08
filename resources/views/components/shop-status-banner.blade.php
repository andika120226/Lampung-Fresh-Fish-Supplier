<!-- Sticky Banner for Closed Shop -->
@if(\App\Helpers\ShopHelper::shouldShowClosedBanner())
    <div class="bg-red-600 text-white py-3 px-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="font-semibold">Toko Sedang Tutup</p>
                    <p class="text-sm text-red-100">{{ \App\Helpers\ShopHelper::getClosedReason() }}</p>
                </div>
            </div>
            <div class="hidden md:block text-sm text-red-100">
                <p>{{ \App\Helpers\ShopHelper::getOperatingHours() }}</p>
            </div>
        </div>
    </div>
@endif
