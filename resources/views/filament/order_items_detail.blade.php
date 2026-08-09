<div class="space-y-4 font-sans">
    @if($record && $record->items && $record->items->count() > 0)
        <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm">
            <table class="w-full text-left text-sm divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-100 dark:bg-gray-800 text-xs font-bold text-gray-900 dark:text-white uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Ukuran / Varian</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3 text-right">Harga Satuan</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
                    @foreach($record->items as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-4 py-3 flex items-center gap-3">
                                @if($item->product && $item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="w-10 h-12 object-contain rounded border border-gray-200 dark:border-gray-700 bg-white p-0.5 flex-shrink-0">
                                @else
                                    <div class="w-10 h-12 bg-gray-100 dark:bg-gray-800 rounded border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-400 text-xs flex-shrink-0">Kopi</div>
                                @endif
                                <span class="font-bold text-gray-900 dark:text-white">{{ $item->product_name }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-bold bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-300 dark:border-gray-700">
                                    {{ $item->grind_size ?? '100gr' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-gray-900 dark:text-white">
                                {{ $item->quantity }}x
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-gray-900 dark:text-white">
                                Rp {{ number_format((int)$item->price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right font-extrabold text-gray-900 dark:text-white">
                                Rp {{ number_format((int)($item->price * $item->quantity), 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Ringkasan Rincian Biaya -->
        <div class="bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 space-y-3 text-sm">
            <div class="flex justify-between text-gray-900 dark:text-white">
                <span class="font-bold text-gray-900 dark:text-white">Subtotal Produk:</span>
                <span class="font-extrabold text-gray-900 dark:text-white">Rp {{ number_format((int)$record->subtotal, 0, ',', '.') }}</span>
            </div>
            @if((int)$record->discount_amount > 0)
                <div class="flex justify-between text-emerald-600 dark:text-emerald-400 font-extrabold">
                    <span>Diskon Kupon ({{ $record->coupon_code }}):</span>
                    <span>- Rp {{ number_format((int)$record->discount_amount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-gray-900 dark:text-white">
                <span class="font-bold text-gray-900 dark:text-white">Ongkos Kirim:</span>
                <span>
                    @if($record->courier === 'pickup' || str_contains(strtolower($record->shipping_address ?? ''), 'ambil di toko'))
                        <span class="text-emerald-600 dark:text-emerald-400 font-bold">Gratis (Ambil di Toko)</span>
                    @elseif((int)$record->shipping_cost === 0)
                        <span class="text-emerald-600 dark:text-emerald-400 font-bold">Gratis (Promo Bebas Ongkir)</span>
                    @else
                        <span class="font-extrabold text-gray-900 dark:text-white">Rp {{ number_format((int)$record->shipping_cost, 0, ',', '.') }}</span>
                    @endif
                </span>
            </div>
            <div class="pt-3 border-t border-gray-300 dark:border-gray-700 flex justify-between font-black text-base text-gray-900 dark:text-white">
                <span>Total Pembayaran:</span>
                <span class="text-emerald-600 dark:text-emerald-400">Rp {{ number_format((int)$record->total_paid, 0, ',', '.') }}</span>
            </div>
        </div>

        @if(!empty($record->order_notes))
            <div class="p-3 bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-900 rounded-xl text-amber-900 dark:text-amber-100 text-xs">
                <span class="font-bold uppercase tracking-wider block mb-1">Catatan Pembeli:</span>
                <p class="italic">"{{ $record->order_notes }}"</p>
            </div>
        @endif
    @else
        <div class="p-4 bg-gray-100 dark:bg-gray-800 border border-dashed border-gray-300 dark:border-gray-700 text-center text-gray-600 dark:text-gray-200 text-xs rounded-xl">
            Belum ada rincian item produk terlampir.
        </div>
    @endif
</div>
