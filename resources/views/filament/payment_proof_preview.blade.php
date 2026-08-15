<div x-data="{ openModal: false }" class="space-y-3 font-sans">
    @if($record && $record->payment_proof_path)
        @php
            $proofUrl = asset('storage/' . $record->payment_proof_path);
            $downloadUrl = route('admin.order.payment-proof', ['order' => $record->id, 'download' => 1]);
            $ext = strtolower(pathinfo($record->payment_proof_path, PATHINFO_EXTENSION));
            $isPdf = $ext === 'pdf';
        @endphp

        <div class="p-4 bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-2.5 border-b border-gray-200 dark:border-gray-700">
                <div>
                    <span class="text-[11px] text-gray-700 dark:text-gray-200 font-bold uppercase tracking-wider block">Bukti Pembayaran</span>
                    <span class="text-xs font-extrabold text-gray-950 dark:text-white">{{ $record->payment_method }} &bull; Rp {{ number_format((int)$record->total_paid, 0, ',', '.') }}</span>
                </div>
                <a href="{{ $downloadUrl }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 dark:bg-amber-600 dark:hover:bg-amber-700 text-gray-950 dark:text-white text-xs font-black rounded-lg shadow-sm transition-colors cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-gray-950 dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span class="text-gray-950 dark:text-white font-black">Unduh File</span>
                </a>
            </div>

            <!-- Compact Thumbnail Preview (Seukuran foto produk) -->
            <div class="flex items-center gap-4">
                @if($isPdf)
                    <div class="flex items-center gap-3 p-3 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm w-full">
                        <div class="w-10 h-10 rounded bg-red-50 dark:bg-red-950/50 text-red-600 dark:text-red-400 flex items-center justify-center font-bold text-xs uppercase">
                            PDF
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-gray-900 dark:text-white truncate">{{ basename($record->payment_proof_path) }}</p>
                            <p class="text-[11px] text-gray-600 dark:text-gray-200">Dokumen PDF Bukti Transfer</p>
                        </div>
                        <a href="{{ $proofUrl }}" target="_blank" class="px-3 py-1.5 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-900 dark:text-white text-xs font-bold rounded-md transition-colors">
                            Buka PDF
                        </a>
                    </div>
                @else
                    <div class="relative group cursor-pointer overflow-hidden rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-900/10 shadow-sm hover:shadow transition-all flex-shrink-0"
                         @click="openModal = true">
                        <img src="{{ $proofUrl }}" alt="Bukti Pembayaran #{{ $record->transaction_id }}" 
                             class="h-24 w-20 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[10px] font-bold gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                            </svg>
                            <span>Perbesar</span>
                        </div>
                    </div>
                    <div class="text-xs space-y-1">
                        <p class="font-extrabold text-gray-900 dark:text-white">Klik gambar thumbnail untuk memperbesar</p>
                        <p class="text-[11px] text-gray-700 dark:text-gray-200 font-medium">Pratinjau cepat dalam layar penuh (Lightbox)</p>
                        <button type="button" @click="openModal = true" class="text-xs text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 font-bold flex items-center gap-1 mt-1 cursor-pointer">
                            <span>Lihat Tampilan Penuh</span> &rarr;
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Lightbox Modal -->
        @if(!$isPdf)
        <div x-show="openModal" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[99999] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
             style="display: none;"
             @keydown.escape.window="openModal = false">
            
            <div class="relative max-w-4xl w-full bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]"
                 @click.away="openModal = false">
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between px-5 py-3.5 bg-gray-900 text-white">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Bukti Pembayaran</span>
                        <span class="text-xs text-gray-400">&bull; Order #{{ $record->transaction_id }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ $downloadUrl }}" target="_blank" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-500 text-white text-xs font-semibold rounded-md transition-colors flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Unduh Original</span>
                        </a>
                        <button type="button" @click="openModal = false" class="p-1.5 text-gray-400 hover:text-white rounded-lg hover:bg-gray-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-4 bg-gray-950 flex justify-center items-center overflow-auto flex-1 min-h-[300px]">
                    <img src="{{ $proofUrl }}" alt="Bukti Pembayaran #{{ $record->transaction_id }}" class="max-h-[75vh] w-auto object-contain rounded shadow-lg">
                </div>

                <!-- Modal Footer -->
                <div class="px-5 py-2.5 bg-gray-900 border-t border-gray-800 text-center text-xs text-gray-400">
                    Tekan <kbd class="px-1.5 py-0.5 bg-gray-800 rounded text-[10px] text-gray-300 font-mono">ESC</kbd> atau klik di luar modal untuk menutup
                </div>
            </div>
        </div>
        @endif
    @else
        <div class="p-4 bg-gray-50 border border-dashed border-gray-200 text-center text-gray-500 text-xs rounded-xl">
            Belum ada bukti pembayaran yang diunggah oleh pembeli untuk pesanan ini.
        </div>
    @endif
</div>
