<div class="space-y-4 font-sans">
    @if($record && $record->items && $record->items->count() > 0)
        <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm">
            <table class="w-full text-left text-sm text-gray-700 divide-y divide-gray-200">
                <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Ukuran / Varian</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3 text-right">Harga Satuan</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach($record->items as $item)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-4 py-3 flex items-center gap-3">
                                @if($item->product && $item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="w-10 h-12 object-contain rounded border border-gray-200 bg-white p-0.5 flex-shrink-0">
                                @else
                                    <div class="w-10 h-12 bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400 text-xs flex-shrink-0">Kopi</div>
                                @endif
                                <span class="font-semibold text-gray-900">{{ $item->product_name }}</span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $item->grind_size ?? '100gr' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-semibold text-gray-900">
                                {{ $item->quantity }}x
                            </td>
                            <td class="px-4 py-3 text-right text-gray-600">
                                Rp {{ number_format((int)$item->price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-900">
                                Rp {{ number_format((int)($item->price * $item->quantity), 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Ringkasan Rincian Biaya -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-2 text-sm">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal Produk:</span>
                <span>Rp {{ number_format((int)$record->subtotal, 0, ',', '.') }}</span>
            </div>
            @if((int)$record->discount_amount > 0)
                <div class="flex justify-between text-emerald-600 font-medium">
                    <span>Diskon Kupon ({{ $record->coupon_code }}):</span>
                    <span>- Rp {{ number_format((int)$record->discount_amount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-gray-600">
                <span>Ongkos Kirim:</span>
                <span>
                    @if($record->courier === 'pickup' || str_contains(strtolower($record->shipping_address ?? ''), 'ambil di toko'))
                        <span class="text-emerald-600 font-semibold">Gratis (Ambil di Toko)</span>
                    @elseif((int)$record->shipping_cost === 0)
                        <span class="text-emerald-600 font-semibold">Gratis (Promo Bebas Ongkir)</span>
                    @else
                        Rp {{ number_format((int)$record->shipping_cost, 0, ',', '.') }}
                    @endif
                </span>
            </div>
            <div class="pt-2 border-t border-gray-200 flex justify-between font-bold text-base text-gray-900">
                <span>Total Pembayaran:</span>
                <span class="text-emerald-700">Rp {{ number_format((int)$record->total_paid, 0, ',', '.') }}</span>
            </div>
        </div>

        @if(!empty($record->order_notes))
            <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-amber-900 text-xs">
                <span class="font-bold uppercase tracking-wider block mb-1">Catatan Pembeli:</span>
                <p class="italic">"{{ $record->order_notes }}"</p>
            </div>
        @endif
    @else
        <div class="p-4 bg-gray-50 border border-dashed border-gray-200 text-center text-gray-500 text-xs">
            Belum ada rincian item produk terlampir.
        </div>
    @endif
</div>
