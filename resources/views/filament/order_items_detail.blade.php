<div class="space-y-4 font-sans">
    <style>
        .dark .fi-order-item-card { background-color: #1f2937 !important; border-color: #374151 !important; color: #ffffff !important; }
        .dark .fi-order-summary-box { background-color: #111827 !important; border-color: #374151 !important; color: #ffffff !important; }
        .dark .fi-order-summary-box *, .dark .fi-order-item-card * { color: #ffffff !important; }
        .dark .fi-order-summary-box .text-emerald-400 { color: #34d399 !important; }
    </style>

    @if($record && $record->items && $record->items->count() > 0)
        <!-- Item Cards List -->
        <div class="space-y-3">
            @foreach($record->items as $item)
                <div class="fi-order-item-card p-3.5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm space-y-2.5">
                    <div class="flex items-start gap-3">
                        
                        <!-- Thumbnail Gambar Fixed 48px x 48px -->
                        @if($item->product && $item->product->image_url)
                            <img src="{{ $item->product->image_url }}" 
                                 alt="{{ $item->product_name }}" 
                                 style="width: 48px !important; height: 48px !important; min-width: 48px !important; max-width: 48px !important; min-height: 48px !important; max-height: 48px !important; object-fit: cover !important;"
                                 class="rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex-shrink-0">
                        @else
                            <div style="width: 48px !important; height: 48px !important; min-width: 48px !important; max-width: 48px !important; min-height: 48px !important; max-height: 48px !important;" class="rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-900 flex-shrink-0 flex items-center justify-center text-gray-700 dark:text-gray-200 text-xs font-bold">
                                Kopi
                            </div>
                        @endif
                        
                        <!-- Info Produk & Subtotal Item (Terletak di Bawah Nama Produk) -->
                        <div class="flex-1 min-w-0 space-y-1.5">
                            <h4 class="font-bold text-sm text-gray-900 dark:text-white truncate">
                                {{ $item->product_name }}
                            </h4>
                            
                            <!-- Varian Ukuran (Plain Text, Tanpa Kotak) & Kuantitas -->
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-200 flex flex-wrap items-center gap-1.5">
                                <span class="font-bold text-gray-900 dark:text-white">{{ $item->grind_size ?? '100gr' }}</span>
                                <span>&bull;</span>
                                <span>{{ $item->quantity }}x @ Rp {{ number_format((int)$item->price, 0, ',', '.') }} / item</span>
                            </div>

                            <!-- Subtotal Item Berada di Bawah Nama Produk & Tidak Keluar Box -->
                            <div class="pt-2 border-t border-gray-100 dark:border-gray-700/80 flex justify-between items-center text-xs">
                                <span class="text-gray-700 dark:text-gray-300 font-bold">Subtotal Item:</span>
                                <span class="font-extrabold text-sm text-gray-900 dark:text-white whitespace-nowrap">
                                    Rp {{ number_format((int)($item->price * $item->quantity), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Ringkasan Rincian Biaya Total (Teks Lurus, Ukuran Konsisten) -->
        <div class="fi-order-summary-box p-4 bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl space-y-2 text-sm">
            <div class="flex justify-between items-center">
                <span class="font-semibold text-gray-800 dark:text-gray-200">Subtotal Produk:</span>
                <span class="font-bold text-gray-900 dark:text-white text-right">Rp {{ number_format((int)$record->subtotal, 0, ',', '.') }}</span>
            </div>
            
            @if((int)$record->discount_amount > 0)
                <div class="flex justify-between items-center text-emerald-600 dark:text-emerald-400 font-bold">
                    <span>Diskon Kupon ({{ $record->coupon_code }}):</span>
                    <span class="text-right">- Rp {{ number_format((int)$record->discount_amount, 0, ',', '.') }}</span>
                </div>
            @endif
            
            <div class="flex justify-between items-center">
                <span class="font-semibold text-gray-800 dark:text-gray-200">Ongkos Kirim:</span>
                <span class="font-bold text-gray-900 dark:text-white text-right">
                    @if($record->courier === 'pickup' || str_contains(strtolower($record->shipping_address ?? ''), 'ambil di toko'))
                        <span class="text-emerald-600 dark:text-emerald-400 font-bold">Gratis (Ambil di Toko)</span>
                    @elseif((int)$record->shipping_cost === 0)
                        <span class="text-emerald-600 dark:text-emerald-400 font-bold">Gratis (Promo Bebas Ongkir)</span>
                    @else
                        <span>Rp {{ number_format((int)$record->shipping_cost, 0, ',', '.') }}</span>
                    @endif
                </span>
            </div>

            <div class="pt-2 border-t border-gray-300 dark:border-gray-700 flex justify-between items-center font-extrabold text-sm sm:text-base">
                <span class="text-gray-900 dark:text-white">Total Pembayaran:</span>
                <span class="text-emerald-600 dark:text-emerald-400 text-right">Rp {{ number_format((int)$record->total_paid, 0, ',', '.') }}</span>
            </div>
        </div>

        @if(!empty($record->order_notes))
            <div class="p-3 bg-amber-50 dark:bg-amber-950/80 border border-amber-200 dark:border-amber-800 rounded-xl text-amber-950 dark:text-amber-100 text-xs">
                <span class="font-bold uppercase tracking-wider block mb-1">Catatan Pembeli:</span>
                <p class="italic">"{{ $record->order_notes }}"</p>
            </div>
        @endif
    @else
        <div class="p-4 bg-gray-100 dark:bg-gray-800 border border-dashed border-gray-300 dark:border-gray-700 text-center text-gray-700 dark:text-gray-200 text-xs rounded-xl">
            Belum ada rincian item produk terlampir.
        </div>
    @endif
</div>
