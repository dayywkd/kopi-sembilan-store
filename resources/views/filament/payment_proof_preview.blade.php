<div class="space-y-4 font-sans">
    @if($record && $record->payment_proof_path)
        @php
            $proofUrl = asset('storage/' . $record->payment_proof_path);
            $downloadUrl = route('admin.order.payment-proof', ['order' => $record->id, 'download' => 1]);
        @endphp

        <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-gray-200">
                <div>
                    <span class="text-xs text-gray-500 font-semibold uppercase tracking-wider block">Bukti Pembayaran Ter-upload</span>
                    <span class="text-sm font-bold text-gray-900">{{ $record->payment_method }} &bull; Rp {{ number_format((int)$record->total_paid, 0, ',', '.') }}</span>
                </div>
                <a href="{{ $downloadUrl }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded shadow-sm transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Download Bukti Pembayaran</span>
                </a>
            </div>

            <!-- Preview Image Container -->
            <div class="flex justify-center bg-gray-900/5 p-3 rounded-lg border border-gray-200/80">
                <a href="{{ $proofUrl }}" target="_blank" title="Klik untuk memperbesar gambar">
                    <img src="{{ $proofUrl }}" alt="Bukti Pembayaran #{{ $record->transaction_id }}" class="max-h-[450px] w-auto object-contain rounded shadow border border-white hover:scale-[1.02] transition-transform duration-200 cursor-zoom-in">
                </a>
            </div>

            <p class="text-[11px] text-gray-500 text-center italic">
                * Klik pada gambar di atas untuk membuka tampilan ukuran penuh di tab baru.
            </p>
        </div>
    @else
        <div class="p-4 bg-gray-50 border border-dashed border-gray-200 text-center text-gray-500 text-xs">
            Belum ada bukti pembayaran yang diunggah oleh pembeli untuk pesanan ini.
        </div>
    @endif
</div>
