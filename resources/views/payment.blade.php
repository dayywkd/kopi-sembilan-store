@extends('layouts.app')

@section('title', 'Pembayaran — ' . $order->transaction_id . ' | Toko Kopi Sembilan')

@section('styles')
<style>
    .label-tiny {
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 0.15em;
        text-transform: uppercase;
    }
    @media (min-width: 768px) {
        .label-tiny { font-size: 12px; letter-spacing: 0.25em; }
    }

    /* Countdown timer */
    @keyframes countdown-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    .countdown-active { animation: countdown-pulse 2s ease-in-out infinite; }

    /* Copy success animation */
    @keyframes copy-flash {
        0% { background: #121212; color: #FFFFFF; }
        100% { background: transparent; color: #121212; }
    }
    .copy-flash { animation: copy-flash 0.4s ease; }

    /* Tab indicator */
    .payment-tab { transition: all 0.3s ease; }
    .payment-tab.active {
        background: #121212;
        color: #FFFFFF;
    }

    /* Step indicator */
    .step-num {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #E5E7EB;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        flex-shrink: 0;
        font-family: 'DM Mono', monospace;
    }

    /* Shimmer animation for unique code highlight */
    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }
    .unique-code-badge {
        background: linear-gradient(90deg, rgba(18,18,18,0.02) 0%, rgba(18,18,18,0.06) 50%, rgba(18,18,18,0.02) 100%);
        background-size: 200% auto;
        animation: shimmer 3s linear infinite;
    }

    /* QRIS card glow */
    .qris-card {
        box-shadow: 0 0 40px rgba(18, 18, 18, 0.02);
        transition: box-shadow 0.3s ease;
    }
    .qris-card:hover {
        box-shadow: 0 0 60px rgba(18, 18, 18, 0.04);
    }

    /* Amount display */
    .amount-display {
        font-feature-settings: "tnum";
        letter-spacing: 0.02em;
    }

    /* Verified badge pulse */
    @keyframes badge-glow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
        50% { box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
    }
    .badge-glow { animation: badge-glow 2s ease infinite; }

    /* Hide scrollbars completely on lightbox proof modal */
    #proof-modal, #proof-modal * {
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }
    #proof-modal::-webkit-scrollbar,
    #proof-modal *::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
</style>
@endsection

@section('content')
<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-container-max mx-auto bg-white">

    @auth
        <div class="mb-6">
            <a href="{{ route('customer.dashboard') }}" class="group inline-flex items-center gap-2 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-4 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer">
                <span class="material-symbols-outlined text-[14px] transition-transform duration-300 group-hover:-translate-x-1">arrow_back</span>
                <span>{{ __trans('Kembali ke Dashboard', 'Back to Dashboard') }}</span>
            </a>
        </div>
    @endauth

    {{-- Header --}}
    <section class="mb-12 border-b border-[#E5E7EB] pb-8">
        <div class="grid grid-cols-12 items-end gap-4">
            <div class="col-span-12 md:col-span-8">
                <span class="label-tiny block mb-2 text-neutral-500">
                    <span class="text-neutral-500">●</span>&nbsp; {{ __trans('Menunggu Pembayaran', 'Awaiting Payment') }}
                </span>
                <h1 class="font-display text-5xl md:text-7xl uppercase italic leading-none text-[#121212]">
                    @if ($order->payment_method === 'QRIS')
                        {{ __trans('Scan & Pay', 'Scan & Pay') }}
                    @else
                        {{ __trans('Transfer & Konfirmasi', 'Transfer & Confirmation') }}
                    @endif
                </h1>
            </div>
            <div class="col-span-12 md:col-span-4 md:text-right">
                <p class="label-tiny text-neutral-500 leading-relaxed">
                    Order <span class="text-[#121212] font-bold">{{ $order->transaction_id }}</span>
                </p>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-12 gap-gutter">

        {{-- LEFT: Payment Instructions --}}
        <div class="col-span-12 lg:col-span-7 space-y-8">

            {{-- Payment Method Tabs (if Awaiting Payment) --}}
            @if (in_array($order->payment_method, ['Bank Transfer', 'Transfer BCA', 'Transfer BRI']))
                {{-- === BANK TRANSFER SECTION === --}}
                <div class="space-y-6">
                    <div class="border-b border-[#E5E7EB] pb-3">
                        <h2 class="label-tiny text-neutral-500">01 / {{ __trans('Instruksi Transfer', 'Transfer Instructions') }}</h2>
                    </div>

                    {{-- Alert Banner --}}
                    <div class="bg-brand-cream border border-brand-accent/20 p-5 flex gap-4 items-start">
                        <span class="material-symbols-outlined text-brand-accent text-[22px] flex-shrink-0 mt-0.5">info</span>
                        <div>
                            <p class="label-tiny text-brand-accent mb-1">{{ __trans('Penting', 'Important') }}</p>
                            <p class="font-sans text-xs text-brand-accent leading-relaxed">
                                {{ __trans('Transfer tepat sesuai nominal dan cantumkan kode pesanan di kolom berita/keterangan.', 'Transfer the exact amount and include the order code in the payment reference field.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Rekening Transfer --}}
                    <div class="grid grid-cols-1 {{ $order->payment_method === 'Bank Transfer' ? 'md:grid-cols-2' : '' }} gap-6">
                        {{-- Rekening BCA --}}
                        @if (in_array($order->payment_method, ['Bank Transfer', 'Transfer BCA']))
                        <div class="border border-[#E5E7EB] bg-[#FFFFFF] p-5 sm:p-7 space-y-6">
                            <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-5">
                                <div>
                                    <p class="label-tiny text-neutral-400 mb-1">{{ __trans('Bank Tujuan', 'Target Bank') }}</p>
                                    <div class="flex items-center gap-3">
                                        <div class="bg-[#005BAC] text-white font-black text-xs px-2.5 py-1 font-sans" style="letter-spacing:0.05em">BCA</div>
                                        <span class="font-display text-xl italic text-[#121212]">Bank Central Asia</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-neutral-300 text-3xl">account_balance</span>
                            </div>

                            <div class="space-y-4">
                                {{-- Nomor Rekening --}}
                                <div>
                                    <p class="label-tiny text-neutral-400 mb-1">{{ __trans('No. Rekening', 'Account No.') }}</p>
                                    <div class="flex items-center gap-2">
                                        <p id="rek-bca" class="font-sans text-xl font-bold tracking-wider text-[#121212]">5550305307</p>
                                        <button onclick="copyToClipboard('5550305307', 'btn-copy-rek-bca')" id="btn-copy-rek-bca" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer" title="Salin nomor rekening">
                                            <span class="material-symbols-outlined text-[14px] text-neutral-600 transition-colors duration-300 group-hover:text-white">content_copy</span>
                                            <span>{{ __trans('SALIN', 'COPY') }}</span>
                                        </button>
                                    </div>
                                </div>

                                {{-- Atas Nama --}}
                                <div>
                                    <p class="label-tiny text-neutral-400 mb-1">{{ __trans('Atas Nama', 'Account Name') }}</p>
                                    <p class="font-sans text-base font-semibold text-[#121212]">Muhammad Fahad</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Rekening BRI --}}
                        @if (in_array($order->payment_method, ['Bank Transfer', 'Transfer BRI']))
                        <div class="border border-[#E5E7EB] bg-[#FFFFFF] p-5 sm:p-7 space-y-6">
                            <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-5">
                                <div>
                                    <p class="label-tiny text-neutral-400 mb-1">{{ __trans('Bank Tujuan', 'Target Bank') }}</p>
                                    <div class="flex items-center gap-3">
                                        <div class="bg-[#00529C] text-white font-black text-xs px-2.5 py-1 font-sans" style="letter-spacing:0.05em">BRI</div>
                                        <span class="font-display text-xl italic text-[#121212]">Bank Rakyat Indonesia</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-neutral-300 text-3xl">account_balance</span>
                            </div>

                            <div class="space-y-4">
                                {{-- Nomor Rekening --}}
                                <div>
                                    <p class="label-tiny text-neutral-400 mb-1">{{ __trans('No. Rekening', 'Account No.') }}</p>
                                    <div class="flex items-center gap-2">
                                        <p id="rek-bri" class="font-sans text-xl font-bold tracking-wider text-[#121212]">010901031684534</p>
                                        <button onclick="copyToClipboard('010901031684534', 'btn-copy-rek-bri')" id="btn-copy-rek-bri" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer" title="Salin nomor rekening">
                                            <span class="material-symbols-outlined text-[14px] text-neutral-600 transition-colors duration-300 group-hover:text-white">content_copy</span>
                                            <span>{{ __trans('SALIN', 'COPY') }}</span>
                                        </button>
                                    </div>
                                </div>

                                {{-- Atas Nama --}}
                                <div>
                                    <p class="label-tiny text-neutral-400 mb-1">{{ __trans('Atas Nama', 'Account Name') }}</p>
                                    <p class="font-sans text-base font-semibold text-[#121212]">Muhammad Fahad</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- Jumlah Transfer --}}
                    <div class="border border-[#E5E7EB] bg-[#FFFFFF] p-5 sm:p-7 space-y-6">
                        <div class="bg-brand-cream border border-[#E5E7EB] p-4 sm:p-6">
                            <p class="label-tiny text-neutral-500 mb-3">{{ __trans('Jumlah Transfer', 'Transfer Amount') }} <span class="text-brand-accent font-bold"></span></p>
                            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                                <div>
                                    <p class="font-sans text-xs text-neutral-500 mb-1">{{ __trans('Total yang harus ditransfer', 'Total amount to transfer') }}</p>
                                    <div class="font-display text-3xl sm:text-4xl md:text-5xl text-[#121212] amount-display leading-none">
                                        {!! $order->formatted_total_paid !!}
                                    </div>
                                </div>
                                <button onclick="copyToClipboard('{{ $order->total_paid }}', 'btn-copy-amount')" id="btn-copy-amount" class="group inline-flex items-center gap-2 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_25px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer whitespace-nowrap">
                                    <span class="material-symbols-outlined text-[16px] text-neutral-600 transition-colors duration-300 group-hover:text-white">content_copy</span>
                                    <span>{{ __trans('Salin Nominal', 'Copy Amount') }}</span>
                                </button>
                            </div>
                        </div>

                        {{-- Berita / Keterangan Transfer --}}
                        <div>
                            <p class="label-tiny text-neutral-400 mb-3">{{ __trans('Berita / Keterangan Transfer', 'Payment Reference / Note') }}</p>
                            <div class="flex items-center gap-3 bg-brand-cream border border-[#E5E7EB] px-5 py-4">
                                <code class="font-mono text-sm text-[#121212] flex-grow">{{ $order->transaction_id }}</code>
                                <button onclick="copyToClipboard('{{ $order->transaction_id }}', 'btn-copy-id')" id="btn-copy-id" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer flex-shrink-0" title="Salin ID Pesanan">
                                    <span class="material-symbols-outlined text-[14px] text-neutral-600 transition-colors duration-300 group-hover:text-white">content_copy</span>
                                    <span>{{ __trans('SALIN', 'COPY') }}</span>
                                </button>
                            </div>
                            <p class="font-sans text-[10px] text-neutral-400 mt-2 leading-relaxed">
                                {{ __trans('Cantumkan kode ini di kolom berita transfer untuk verifikasi pesanan.', 'Include this code in the transfer reference field for order verification.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Steps --}}
                    <div class="border-b border-[#E5E7EB] pb-3 mt-10">
                        <h2 class="label-tiny text-neutral-500">02 / {{ __trans('Langkah Pembayaran', 'Payment Steps') }}</h2>
                    </div>

                    @php
                        $isBCA = $order->payment_method === 'Transfer BCA';
                        $isBRI = $order->payment_method === 'Transfer BRI';
                        
                        $step2 = __trans('Pilih menu Transfer → ke Rekening Bank (BCA atau BRI).', 'Select Transfer → to Bank Account (BCA or BRI).');
                        if ($isBCA) {
                            $step2 = __trans('Pilih menu Transfer → ke Rekening Bank BCA.', 'Select Transfer → to BCA Bank Account.');
                        } elseif ($isBRI) {
                            $step2 = __trans('Pilih menu Transfer → ke Rekening Bank BRI.', 'Select Transfer → to BRI Bank Account.');
                        }
                        
                        $step3 = __trans('Masukkan nomor rekening tujuan (<strong class="text-[#121212]">5550305307</strong> untuk BCA atau <strong class="text-[#121212]">010901031684534</strong> untuk BRI) atas nama <strong class="text-[#121212]">Muhammad Fahad</strong>.', 'Enter recipient account number (<strong class="text-[#121212]">5550305307</strong> for BCA or <strong class="text-[#121212]">010901031684534</strong> for BRI) under <strong class="text-[#121212]">Muhammad Fahad</strong>.');
                        if ($isBCA) {
                            $step3 = __trans('Masukkan nomor rekening tujuan (<strong class="text-[#121212]">5550305307</strong>) atas nama <strong class="text-[#121212]">Muhammad Fahad</strong>.', 'Enter recipient account number (<strong class="text-[#121212]">5550305307</strong>) under <strong class="text-[#121212]">Muhammad Fahad</strong>.');
                        } elseif ($isBRI) {
                            $step3 = __trans('Masukkan nomor rekening tujuan (<strong class="text-[#121212]">010901031684534</strong>) atas nama <strong class="text-[#121212]">Muhammad Fahad</strong>.', 'Enter recipient account number (<strong class="text-[#121212]">010901031684534</strong>) under <strong class="text-[#121212]">Muhammad Fahad</strong>.');
                        }
                        
                        $steps = [
                            [__trans('Buka aplikasi m-banking atau ATM Bank Anda.', 'Open your m-banking app or Bank ATM.'), 'phone_android'],
                            [$step2, 'compare_arrows'],
                            [$step3, 'dialpad'],
                            [__trans('Masukkan nominal transfer <strong class="text-black underline underline-offset-2">PERSIS TEPAT</strong> sesuai yang tertera.', 'Enter transfer amount <strong class="text-black underline underline-offset-2">EXACTLY AS SHOWN</strong>.'), 'payments'],
                            [__trans('Isi berita transfer dengan kode pesanan: <strong class="font-mono text-[#121212]">' . $order->transaction_id . '</strong>', 'Fill transfer reference with order code: <strong class="font-mono text-[#121212]">' . $order->transaction_id . '</strong>'), 'edit_note'],
                            [__trans('Konfirmasi dan selesaikan transfer. Simpan bukti transfer Anda.', 'Confirm and complete transfer. Save your receipt.'), 'check_circle'],
                        ];
                    @endphp

                    <div class="space-y-4">
                        @foreach ($steps as $i => [$step, $icon])
                        <div class="flex items-start gap-4 py-4 border-b border-[#E5E7EB]/50 last:border-0">
                            <div class="step-num bg-neutral-50 text-neutral-500">{{ $i + 1 }}</div>
                            <div class="flex-grow">
                                <p class="font-sans text-sm text-neutral-700 leading-relaxed">{!! $step !!}</p>
                            </div>
                            <span class="material-symbols-outlined text-neutral-300 text-[20px] flex-shrink-0">{{ $icon }}</span>
                        </div>
                        @endforeach
                    </div>

                    {{-- Konfirmasi via WhatsApp --}}
                    <div class="border-b border-[#E5E7EB] pb-3 mt-10">
                        <h2 class="label-tiny text-neutral-500">03 / {{ __trans('Konfirmasi Pembayaran', 'Payment Confirmation') }}</h2>
                    </div>

                    <div class="bg-brand-cream border border-[#E5E7EB] p-6 space-y-5">
                        <p class="font-sans text-sm text-neutral-600 leading-relaxed">
                            {{ __trans('Setelah melakukan transfer, silakan kirimkan bukti pembayaran Anda langsung ke WhatsApp kami untuk konfirmasi instan.', 'After completing transfer, please send your payment proof directly to our WhatsApp for instant confirmation.') }}
                        </p>
                        <a id="wa-confirm-btn" href="#" target="_blank" rel="noopener noreferrer"
                           class="group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-emerald-500/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(37,211,102,0.5)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                            <svg class="fill-current text-[#25D366] transition-colors duration-300 group-hover:text-white group-hover:scale-110" style="width:20px;height:20px;" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.498 1.452 5.43 1.453 5.414 0 9.82-4.402 9.823-9.817.002-2.624-1.02-5.09-2.88-6.953-1.862-1.863-4.33-2.887-6.954-2.889-5.422 0-9.827 4.404-9.831 9.82-.001 1.943.506 3.841 1.47 5.509l-.965 3.526 3.61-.947zm11.231-6.793c-.302-.152-1.791-.883-2.073-.985-.282-.102-.489-.152-.696.152-.207.304-.799.985-.979 1.187-.18.203-.361.228-.663.077-1.127-.565-1.928-1.01-2.697-2.327-.2-.343.2-.319.574-1.066.06-.122.03-.228-.015-.319-.045-.091-.489-1.18-.671-1.616-.177-.428-.356-.369-.489-.376-.127-.007-.272-.008-.418-.008-.145 0-.382.054-.582.273-.2.22-.763.746-.763 1.82 0 1.073.782 2.107.891 2.254.11.147 1.54 2.349 3.729 3.291.52.224.926.358 1.242.459.522.167 1.002.143 1.379.087.42-.063 1.291-.527 1.472-1.034.18-.506.18-.94.127-1.034-.053-.09-.203-.152-.505-.304z"/>
                            </svg>
                            <span>{{ __trans('Kirim Bukti via WhatsApp', 'Send Proof via WhatsApp') }}</span>
                        </a>

                        <div class="flex items-center my-4">
                            <div class="flex-grow border-t border-neutral-200"></div>
                            <span class="px-3 text-neutral-400 text-[10px] font-sans font-bold uppercase tracking-wider">{{ __trans('Atau', 'Or') }}</span>
                            <div class="flex-grow border-t border-neutral-200"></div>
                        </div>

                        <form action="{{ route('order.payment.confirm', $order->uuid) }}" method="POST">
                            @csrf
                            <button type="submit" class="group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                                <span class="material-symbols-outlined text-[18px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">check_circle</span>
                                <span>{{ __trans('Saya Sudah Bayar', 'I Have Paid') }}</span>
                            </button>
                        </form>

                        <p class="font-sans text-[10px] text-center text-neutral-400 uppercase tracking-wider">
                            {{ __trans('Pesanan akan diproses setelah pembayaran terverifikasi oleh tim kami (maks. 1×24 jam)', 'Order will be processed after payment verification by our team (max. 1x24h)') }}
                        </p>
                    </div>
                </div>

            @elseif ($order->payment_method === 'QRIS')
                {{-- === QRIS SECTION === --}}
                <div class="space-y-6">
                    <div class="border-b border-[#E5E7EB] pb-3 flex justify-between items-center">
                        <h2 class="label-tiny text-neutral-500">01 / Scan QRIS</h2>
                        {{-- Timer Hitung Mundur (Idea 2) --}}
                        <div id="qris-timer-badge" class="bg-amber-50 border border-amber-200 text-amber-800 text-[10px] font-mono px-3 py-1 flex items-center gap-1.5 font-bold shadow-xs">
                            <span class="material-symbols-outlined text-xs text-amber-600 animate-pulse">timer</span>
                            <span>{{ __trans('SISA WAKTU:', 'TIME LEFT:') }} <strong id="qris-countdown-text">23:59:59</strong></span>
                        </div>
                    </div>

                    {{-- QRIS Card --}}
                    <div class="qris-card border border-[#E5E7EB] bg-brand-cream p-5 sm:p-8 text-center space-y-6">
                        {{-- Total to Pay --}}
                        <div>
                            <p class="label-tiny text-neutral-400 mb-1">{{ __trans('Total Pembayaran', 'Total Payment') }}</p>
                            <div class="font-display text-4xl sm:text-5xl md:text-6xl text-[#121212] amount-display">
                                {!! $order->formatted_total_paid !!}
                            </div>
                        </div>

                        {{-- QRIS Code Rendering Container (Dynamic Payload) --}}
                        <div class="relative inline-block">
                            {{-- Container Dynamic QR Code --}}
                            <div id="dynamic-qris-card" class="w-64 h-64 md:w-72 md:h-72 mx-auto bg-white p-3 border border-[#E5E7EB] shadow-lg flex flex-col justify-center items-center">
                                <div id="qris-code-target" class="w-full h-full flex justify-center items-center"></div>
                            </div>

                            {{-- Container Static QR Code (Fallback Mode) --}}
                            <div id="static-qris-card" class="hidden w-64 h-64 md:w-72 md:h-72 mx-auto bg-white p-3 border border-[#E5E7EB] shadow-lg">
                                <img src="{{ asset('images/qris-toko.jpg') }}" alt="QRIS Toko Kopi Sembilan Manual" fetchpriority="high" loading="eager" class="w-full h-full object-contain">
                            </div>
                        </div>

                        {{-- Action Buttons: Download to Gallery & Fallback Switcher --}}
                        <div class="space-y-3 max-w-sm mx-auto pt-2">
                            {{-- Tombol Simpan QRIS ke Galeri --}}
                            <button type="button" onclick="downloadQrisImage()" 
                                    class="w-full flex items-center justify-center gap-2 bg-[#121212] hover:bg-neutral-800 text-white font-sans text-xs font-bold uppercase tracking-wider py-3.5 px-4 transition-all duration-200 active:scale-95 shadow-md">
                                <span class="material-symbols-outlined text-base">download_for_offline</span>
                                <span>{{ __trans('Simpan Gambar QRIS ke Galeri', 'Save QRIS Image to Gallery') }}</span>
                            </button>

                            {{-- Fallback Switcher Link (Tanpa Garis Bawah / No Underline, Ikon Sesuai Tema, Bilingual) --}}
                            <button type="button" onclick="toggleQrisMode()" id="qris-toggle-btn" 
                                    class="text-[11px] text-neutral-500 hover:text-[#121212] transition-colors inline-flex items-center gap-1.5 mx-auto pt-1 cursor-pointer no-underline border-0 bg-transparent">
                                <span id="qris-toggle-icon" class="material-symbols-outlined text-[15px] text-neutral-400">sync</span>
                                <span id="qris-toggle-label">{{ __trans('Bermasalah saat scan? Tampilkan QRIS Statis Manual', 'Having scan issues? Switch to Manual Static QRIS') }}</span>
                            </button>
                        </div>
                    </div>

                    {{-- Steps QRIS --}}
                    <div class="border-b border-[#E5E7EB] pb-3">
                        <h2 class="label-tiny text-neutral-500">02 / {{ __trans('Cara Pembayaran QRIS', 'How to Pay via QRIS') }}</h2>
                    </div>
                    <div class="space-y-4">
                        @foreach ([
                            [__trans('Buka aplikasi pembayaran Anda (GoPay, OVO, Dana, ShopeePay, m-banking, dll.)', 'Open your payment app (GoPay, OVO, Dana, ShopeePay, m-banking, etc.)'), 'phone_android'],
                            [__trans('Pilih menu <strong class="text-[#121212]">Scan QR</strong> atau <strong class="text-[#121212]">QRIS</strong>.', 'Select <strong class="text-[#121212]">Scan QR</strong> or <strong class="text-[#121212]">QRIS</strong> menu.'), 'qr_code_scanner'],
                            [__trans('Arahkan kamera ke QR code di atas.', 'Point your camera at the QR code above.'), 'photo_camera'],
                            [__trans('Pastikan nominal pembayaran sesuai: <strong class="font-mono text-black font-bold">Rp ', 'Ensure payment amount matches: <strong class="font-mono text-black font-bold">Rp ') . number_format($order->total_paid, 0, ',', '.') . '</strong>', 'payments'],
                            [__trans('Konfirmasi pembayaran dan selesai!', 'Confirm payment and you are done!'), 'check_circle'],
                        ] as $i => [$step, $icon])
                        <div class="flex items-start gap-4 py-4 border-b border-[#E5E7EB]/50 last:border-0">
                            <div class="step-num bg-neutral-50 text-neutral-500">{{ $i + 1 }}</div>
                            <p class="font-sans text-sm text-neutral-700 leading-relaxed flex-grow">{!! $step !!}</p>
                            <span class="material-symbols-outlined text-neutral-300 text-[20px] flex-shrink-0">{{ $icon }}</span>
                        </div>
                        @endforeach
                    </div>

                    {{-- Konfirmasi via WhatsApp --}}
                    <div class="border-b border-[#E5E7EB] pb-3 mt-6">
                        <h2 class="label-tiny text-neutral-500">03 / {{ __trans('Konfirmasi Pembayaran', 'Payment Confirmation') }}</h2>
                    </div>
                    <div class="bg-brand-cream border border-[#E5E7EB] p-6 space-y-5">
                        <p class="font-sans text-sm text-neutral-600 leading-relaxed">
                            {{ __trans('Setelah melakukan scan, silakan kirimkan bukti pembayaran QRIS Anda langsung ke WhatsApp kami untuk konfirmasi instan.', 'After scanning, please send your QRIS payment proof directly to our WhatsApp for instant confirmation.') }}
                        </p>
                        <a id="wa-confirm-btn" href="#" target="_blank" rel="noopener noreferrer"
                           class="group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-emerald-500/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(37,211,102,0.5)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                            <svg class="fill-current text-[#25D366] transition-colors duration-300 group-hover:text-white group-hover:scale-110" style="width:20px;height:20px;" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.498 1.452 5.43 1.453 5.414 0 9.82-4.402 9.823-9.817.002-2.624-1.02-5.09-2.88-6.953-1.862-1.863-4.33-2.887-6.954-2.889-5.422 0-9.827 4.404-9.831 9.82-.001 1.943.506 3.841 1.47 5.509l-.965 3.526 3.61-.947zm11.231-6.793c-.302-.152-1.791-.883-2.073-.985-.282-.102-.489-.152-.696.152-.207.304-.799.985-.979 1.187-.18.203-.361.228-.663.077-1.127-.565-1.928-1.01-2.697-2.327-.2-.343.2-.319.574-1.066.06-.122.03-.228-.015-.319-.045-.091-.489-1.18-.671-1.616-.177-.428-.356-.369-.489-.376-.127-.007-.272-.008-.418-.008-.145 0-.382.054-.582.273-.2.22-.763.746-.763 1.82 0 1.073.782 2.107.891 2.254.11.147 1.54 2.349 3.729 3.291.52.224.926.358 1.242.459.522.167 1.002.143 1.379.087.42-.063 1.291-.527 1.472-1.034.18-.506.18-.94.127-1.034-.053-.09-.203-.152-.505-.304z"/>
                            </svg>
                            <span>{{ __trans('Kirim Bukti QRIS via WhatsApp', 'Send QRIS Proof via WhatsApp') }}</span>
                        </a>

                        <div class="flex items-center my-4">
                            <div class="flex-grow border-t border-neutral-200"></div>
                            <span class="px-3 text-neutral-400 text-[10px] font-sans font-bold uppercase tracking-wider">{{ __trans('Atau', 'Or') }}</span>
                            <div class="flex-grow border-t border-neutral-200"></div>
                        </div>

                        <form action="{{ route('order.payment.confirm', $order->uuid) }}" method="POST">
                            @csrf
                            <button type="submit" class="group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                                <span class="material-symbols-outlined text-[18px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">check_circle</span>
                                <span>{{ __trans('Saya Sudah Bayar', 'I Have Paid') }}</span>
                            </button>
                        </form>

                        <p class="font-sans text-[10px] text-center text-neutral-400 uppercase tracking-wider">
                            {{ __trans('Tim kami akan memverifikasi pembayaran dan menyiapkan pesanan Anda.', 'Our team will verify payment and prepare your order.') }}
                        </p>
                    </div>
                </div>
            @endif

            @if (in_array((string) $order->status, ['Awaiting Payment', 'Awaiting Verification']))
                <section class="border border-[#E5E7EB] bg-white p-5 sm:p-7 space-y-5" aria-labelledby="payment-proof-title">
                    <div class="border-b border-[#E5E7EB] pb-3">
                        <h2 id="payment-proof-title" class="label-tiny text-neutral-500">
                            {{ __trans('04 / Unggah Bukti Pembayaran', '04 / Upload Payment Proof') }}
                        </h2>
                    </div>

                    @if (session('confirm_success'))
                        <div class="border border-green-300 bg-green-50 p-4 text-xs font-sans text-green-800 flex items-start gap-3">
                            <span class="material-symbols-outlined text-green-600 text-xl flex-shrink-0 mt-0.5">check_circle</span>
                            <div>
                                <p class="font-bold uppercase tracking-wider text-[11px] text-green-900">{{ __trans('Berhasil Diunggah & Terbaca!', 'Successfully Uploaded & Read!') }}</p>
                                <p class="text-xs text-green-800 mt-1 leading-relaxed">{{ session('confirm_success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($errors->has('payment_proof'))
                        <div class="border border-red-200 bg-red-50 p-4 text-xs font-sans text-red-700 flex items-center gap-2" role="alert">
                            <span class="material-symbols-outlined text-red-600 text-lg">error</span>
                            <span>{{ $errors->first('payment_proof') }}</span>
                        </div>
                    @endif

                    {{-- Visual Card for Uploaded Payment Proof --}}
                    @if ($order->payment_proof_path)
                        <div class="border border-green-200 bg-green-50/50 p-5 space-y-4">
                            <div class="flex items-center justify-between border-b border-green-200/70 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-green-600 text-lg">verified</span>
                                    <span class="font-bold text-xs uppercase tracking-wider text-green-900">
                                        {{ __trans('Bukti Pembayaran Terbaca & Tersimpan', 'Payment Proof Uploaded & Verified') }}
                                    </span>
                                </div>
                                <span class="text-[10px] text-green-700 font-mono">
                                    {{ $order->payment_proof_uploaded_at ? \Carbon\Carbon::parse($order->payment_proof_uploaded_at)->timezone('Asia/Jakarta')->format('d M Y H:i') : '' }}
                                </span>
                            </div>

                            @php
                                $ext = strtolower(pathinfo($order->payment_proof_path, PATHINFO_EXTENSION));
                                $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
                                $fileUrl = asset('storage/' . $order->payment_proof_path);
                            @endphp

                            <div class="flex flex-col sm:flex-row items-center gap-4">
                                @if ($isImg)
                                    <div class="w-24 h-24 sm:w-28 sm:h-28 bg-white border border-green-200 p-1 flex-shrink-0 overflow-hidden shadow-sm">
                                        <img src="{{ $fileUrl }}" alt="Bukti Pembayaran {{ $order->transaction_id }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-20 h-20 bg-white border border-green-200 flex items-center justify-center text-red-600 flex-shrink-0 shadow-sm">
                                        <span class="material-symbols-outlined text-4xl">picture_as_pdf</span>
                                    </div>
                                @endif

                                <div class="space-y-2 text-center sm:text-left flex-grow min-w-0">
                                    <p class="text-xs font-semibold text-neutral-800 truncate">
                                        {{ basename($order->payment_proof_path) }}
                                    </p>
                                    <p class="text-[11px] text-neutral-600 leading-relaxed">
                                        {{ __trans('Bukti transfer/QRIS Anda sudah tersimpan dan dapat dibaca oleh sistem.', 'Your transfer/QRIS proof is saved and readable by the system.') }}
                                    </p>
                                    <button type="button" onclick="openProofModal()" class="group inline-flex items-center gap-2.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_25px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer mt-1">
                                        <span class="material-symbols-outlined text-[16px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">visibility</span>
                                        <span>{{ __trans('Lihat Bukti Foto Penuh', 'View Full Photo') }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- In-Page Lightbox Modal with Glowing Glassmorphism Back Button --}}
                        <div id="proof-modal" class="fixed inset-0 top-0 left-0 right-0 bottom-0 w-screen h-screen min-h-screen z-[999999] bg-black/95 backdrop-blur-xl hidden flex flex-col items-center justify-between p-4 sm:p-8 border-none overflow-hidden" onclick="if(event.target === this) closeProofModal()">
                            {{-- Top Bar with Glassmorphism Back Button --}}
                            <div class="w-full flex justify-start items-center max-w-5xl mx-auto py-2">
                                <button type="button" onclick="closeProofModal()" class="group inline-flex items-center gap-2.5 bg-white/10 backdrop-blur-md border border-white/20 text-white px-6 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition-all duration-300 hover:bg-white hover:text-[#121212] hover:border-white hover:shadow-[0_0_30px_rgba(255,255,255,0.75)] hover:scale-105 active:scale-95 cursor-pointer">
                                    <span class="material-symbols-outlined text-lg transition-transform duration-300 group-hover:-translate-x-1">arrow_back</span>
                                    <span>{{ __trans('Kembali', 'Back') }}</span>
                                </button>
                            </div>

                            {{-- Centered Image Container --}}
                            <div class="my-auto max-h-[80vh] flex items-center justify-center overflow-hidden p-2">
                                @if ($isImg)
                                    <img src="{{ $fileUrl }}" alt="Bukti Pembayaran {{ $order->transaction_id }}" class="max-h-[76vh] max-w-[90vw] object-contain border-4 border-white shadow-[0_0_50px_rgba(0,0,0,0.8)] bg-white rounded-sm">
                                @else
                                    <iframe src="{{ $fileUrl }}" class="w-[85vw] h-[76vh] border-0 bg-white shadow-2xl rounded-sm"></iframe>
                                @endif
                            </div>

                            {{-- Bottom Hint --}}
                            <div class="text-center text-white/50 text-[10px] uppercase tracking-widest pb-2">
                                {{ __trans('Tekan tombol Kembali atau tombol ESC untuk menutup', 'Press Back button or ESC key to close') }}
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('order.payment.proof', $order->uuid) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <label for="payment-proof" class="flex min-h-36 cursor-pointer flex-col items-center justify-center gap-2 border border-dashed border-neutral-300 bg-neutral-50 px-5 py-6 text-center transition-colors hover:border-[#121212] focus-within:border-[#121212]">
                            <span class="material-symbols-outlined text-3xl text-neutral-400">upload_file</span>
                            <span id="payment-proof-label" class="font-sans text-sm font-semibold text-[#121212]">
                                @if ($order->payment_proof_path)
                                    {{ __trans('Pilih file baru untuk mengganti', 'Choose a new file to replace') }}
                                @else
                                    @if ($order->payment_method === 'QRIS')
                                        {{ __trans('Pilih foto bukti QRIS', 'Choose QRIS proof photo') }}
                                    @else
                                        {{ __trans('Pilih foto bukti transfer', 'Choose bank transfer proof photo') }}
                                    @endif
                                @endif
                            </span>
                            <span class="font-sans text-[10px] uppercase text-neutral-400">JPG, PNG, WEBP, PDF · MAX 4 MB</span>

                            {{-- Live Client-side Image Thumbnail Preview Container --}}
                            <div id="live-preview-container" class="hidden mt-2 flex flex-col items-center gap-2">
                                <img id="live-image-preview" src="#" alt="Preview Foto" class="max-h-32 object-contain border border-neutral-200 p-1 bg-white">
                                <span id="live-file-info" class="text-xs font-bold text-green-700 bg-green-50 px-3 py-1 border border-green-200"></span>
                            </div>

                            <input id="payment-proof" name="payment_proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" required class="sr-only"
                                   onchange="handleFileSelect(this)">
                        </label>

                        <button type="submit" id="upload-proof-btn" class="btn-primary-action group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                            <span class="material-symbols-outlined text-[18px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">cloud_upload</span>
                            <span>{{ $order->payment_proof_path ? __trans('Unggah Ulang Bukti', 'Replace Payment Proof') : __trans('Kirim Bukti Pembayaran', 'Submit Payment Proof') }}</span>
                        </button>
                    </form>
                </section>
            @endif
        </div>

        {{-- RIGHT: Order Summary Sticky --}}
        <div class="col-span-12 lg:col-span-5">
            <div class="lg:sticky lg:top-28 space-y-6">

                {{-- Order Summary Card --}}
                <div class="border border-[#E5E7EB] bg-brand-cream p-5 sm:p-8 space-y-8">
                    <h3 class="label-tiny text-neutral-500 border-b border-[#E5E7EB] pb-4">{{ __trans('Ringkasan Pesanan', 'Order Summary') }}</h3>

                    {{-- Items --}}
                    <div class="space-y-5">
                        @foreach ($order->items as $item)
                        <div class="flex gap-4 items-center">
                            <div class="w-14 h-18 bg-white border border-[#E5E7EB] overflow-hidden flex-shrink-0 flex items-center justify-center p-0.5" style="height:72px;width:56px;">
                                @if ($item->product)
                                    <img class="w-full h-full object-contain"
                                         src="{{ $item->product->image_url }}"
                                         alt="{{ $item->product_name }}">
                                @else
                                    <img class="w-full h-full object-contain"
                                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuDb1xpGK5YLtJgXI-Ej1XU8ac6A9zyZ3XMT2g1GnouDhIOXyC-Fh84tjYy6_XxxAxnRgIQNWAC7YknFDTODxK-LmO33YfLZkTikQ2NqiTIx13hRNaJ_l5JBC_6eXsTpsGE5SaZhf-jW8qhKaqWnrC6r0exbZgrfWGpxCAKsHrS3IGSDSs8d2qdXT1iynwNKSuA0ZasXNXXWld-R4vJZkRF5jPsQlHUonMDp1PeAJAQdY4q6g0xNazyE_dgGTy_s46dg1Fdd0H1og7w"
                                         alt="{{ $item->product_name }}">
                                @endif
                            </div>
                            <div class="flex-grow min-w-0">
                                <h4 class="font-display text-sm uppercase italic leading-tight truncate text-[#121212]">{{ $item->product_name }}</h4>
                                <p class="label-tiny text-[9px] text-neutral-400 mt-1">{{ $item->grind_size }} | QTY: {{ $item->quantity }}</p>
                                <span class="font-sans text-xs font-semibold mt-1 block text-neutral-800">
                                    Rp. {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Totals --}}
                    <div class="border-t border-[#E5E7EB] pt-6 space-y-3 font-sans text-sm text-neutral-700">
                        <div class="flex justify-between">
                            <span class="text-neutral-500">{{ __trans('Subtotal', 'Subtotal') }}</span>
                            <span class="font-semibold text-neutral-800">Rp. {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if ((float)($order->discount_amount ?? 0) > 0)
                        <div class="flex justify-between text-emerald-600 font-medium">
                            <span>{{ __trans('Diskon Kupon', 'Coupon Discount') }} {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</span>
                            <span class="font-semibold">-Rp. {{ number_format((float)$order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-neutral-500">{{ __trans('Ongkos Kirim', 'Shipping Fee') }}</span>
                            <span class="font-semibold text-neutral-800">
                                {{ $order->shipping_cost == 0 ? __trans('GRATIS', 'FREE') : 'Rp. ' . number_format($order->shipping_cost, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t border-[#E5E7EB]">
                            <span class="label-tiny font-bold text-neutral-800">{{ __trans('Total Bayar', 'Total Amount') }}</span>
                            <div class="text-right">
                                <div class="font-display text-2xl leading-none text-[#121212]">{!! $order->formatted_total_paid !!}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Shipping Info --}}
                <div class="border border-[#E5E7EB] bg-brand-cream p-6 space-y-4">
                    @if (str_contains(strtolower($order->shipping_address), 'ambil di toko'))
                        <h3 class="label-tiny text-neutral-500">{{ __trans('Info Penerimaan (Local Pickup)', 'Pickup Info (Local Pickup)') }}</h3>
                        <div class="font-sans text-sm space-y-2 text-neutral-600">
                            <p class="font-semibold text-[#121212]">{{ $order->first_name }} {{ $order->last_name }}</p>
                            <p>{{ $order->email }}</p>
                            <p class="text-xs leading-relaxed mt-2 text-neutral-500">
                                <strong>{{ __trans('Metode:', 'Method:') }}</strong> {{ __trans('Ambil Sendiri di Toko', 'Store Pickup') }}<br>
                                <strong>{{ __trans('Lokasi:', 'Location:') }}</strong> Roastery Toko Kopi Sembilan (Kutorejo, Tuban)<br>
                                <span class="text-neutral-400">{{ __trans('Silakan ambil pesanan Anda setelah status berubah menjadi "Packing" (siap diambil).', 'Please pick up your order once the status changes to "Packing" (ready for pickup).') }}</span>
                            </p>
                        </div>
                    @else
                        <h3 class="label-tiny text-neutral-500">{{ __trans('Info Pengiriman', 'Shipping Info') }}</h3>
                        <div class="font-sans text-sm space-y-2 text-neutral-600">
                            <p class="font-semibold text-[#121212]">{{ $order->first_name }} {{ $order->last_name }}</p>
                            <p>{{ $order->email }}</p>
                            <p class="text-xs leading-relaxed mt-2 text-neutral-500">
                                {{ $order->shipping_address }}<br>
                                {{ $order->city }}{{ $order->postal_code ? ', ' . $order->postal_code : '' }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- CTA to Tracking Page --}}
                <a href="{{ route('order.tracking', $order->uuid) }}"
                   class="group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[16px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">track_changes</span>
                    <span>{{ __trans('Lihat Status Pesanan', 'View Order Status') }}</span>
                </a>
                <a href="{{ route('order.invoice.download', $order->uuid) }}?view=1" target="_blank"
                   class="group flex w-full items-center justify-center gap-2.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_25px_rgba(18,18,18,0.35)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[16px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">print</span>
                    <span>{{ __trans('Cetak / Preview Invoice', 'Print / Preview Invoice') }}</span>
                </a>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    // WhatsApp confirmation link builder
    function buildWALink() {
        const txId = '{{ $order->transaction_id }}';
        const name = '{{ $order->first_name }} {{ $order->last_name }}';
        const total = '{{ number_format($order->total_paid, 0, ",", ".") }}';
        const method = '{{ $order->payment_method }}';
        const phoneOwner = '628132869806';

        let message = '';
        if (method !== 'QRIS') {
            message =
                `Halo Toko Kopi Sembilan,\n\n` +
                `Saya ingin melakukan konfirmasi pembayaran untuk pesanan berikut:\n\n` +
                `- Nomor Pesanan: *${txId}*\n` +
                `- Nama Lengkap: ${name}\n` +
                `- Metode Pembayaran: ${method}\n` +
                `- Nominal Transfer: Rp. ${total}\n\n` +
                `[Bukti transfer telah saya lampirkan]\n\n` +
                `Mohon bantuannya untuk segera diverifikasi. Terima kasih.`;
        } else {
            message =
                `Halo Toko Kopi Sembilan,\n\n` +
                `Saya ingin melakukan konfirmasi pembayaran QRIS untuk pesanan berikut:\n\n` +
                `- Nomor Pesanan: *${txId}*\n` +
                `- Nama Lengkap: ${name}\n` +
                `- Metode Pembayaran: QRIS\n` +
                `- Nominal Pembayaran: Rp. ${total}\n\n` +
                `[Bukti pembayaran QRIS telah saya lampirkan]\n\n` +
                `Mohon bantuannya untuk segera diproses. Terima kasih.`;
        }

        const waBtn = document.getElementById('wa-confirm-btn');
        if (waBtn) {
            waBtn.href = `https://wa.me/${phoneOwner}?text=${encodeURIComponent(message)}`;
        }
    }

    // Copy to clipboard function
    function copyToClipboard(text, btnId) {
        navigator.clipboard.writeText(text).then(() => {
            const btn = document.getElementById(btnId);
            if (!btn) return;

            const originalHtml = btn.innerHTML;
            btn.innerHTML = `<span class="material-symbols-outlined text-[16px] text-green-600">check</span>`;
            btn.classList.add('border-green-600');

            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.classList.remove('border-green-600');
            }, 2000);
        }).catch(() => {
            // Fallback for older browsers
            const el = document.createElement('textarea');
            el.value = text;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
        });
    }

    // Live Client-side Image Reader & File Preview Handler
    function handleFileSelect(input) {
        const file = input.files[0];
        const label = document.getElementById('payment-proof-label');
        const container = document.getElementById('live-preview-container');
        const imgPreview = document.getElementById('live-image-preview');
        const fileInfo = document.getElementById('live-file-info');

        if (!file) {
            if (container) container.classList.add('hidden');
            return;
        }

        if (label) label.textContent = file.name;

        const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        if (fileInfo) fileInfo.textContent = `✓ Berkas Terbaca: ${file.name} (${sizeInMB} MB)`;

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (imgPreview) {
                    imgPreview.src = e.target.result;
                    imgPreview.classList.remove('hidden');
                }
                if (container) container.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            if (imgPreview) imgPreview.classList.add('hidden');
            if (container) container.classList.remove('hidden');
        }
    }

    // Modal Lightbox for Payment Proof Photo with Back Button
    function openProofModal() {
        const modal = document.getElementById('proof-modal');
        if (modal) {
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeProofModal() {
        const modal = document.getElementById('proof-modal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeProofModal();
        }
    });

    // === QRIS DINAMIS LOGIC & FEATURES ===
    window.QRIS_PAYLOAD = @json($qrisPayload ?? '');
    window.QRIS_EXPIRES_AT = new Date(@json($order->created_at->addHour()->toIso8601String())).getTime();
    window.qrisMode = 'dynamic';

    function initDynamicQris() {
        const target = document.getElementById('qris-code-target');
        if (!target || !window.QRIS_PAYLOAD) return;

        target.innerHTML = '';
        if (typeof QRCode !== 'undefined') {
            new QRCode(target, {
                text: window.QRIS_PAYLOAD,
                width: 240,
                height: 240,
                colorDark : "#121212",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.M
            });
            // Immediately strip title attributes created by QRCode.js to prevent browser tooltip popups
            setTimeout(() => {
                target.querySelectorAll('*').forEach(el => el.removeAttribute('title'));
            }, 50);
        } else {
            // Fallback render canvas if CDN hasn't loaded yet
            const canvas = document.createElement('canvas');
            canvas.width = 240;
            canvas.height = 240;
            target.appendChild(canvas);
        }
    }

    // Download QRIS Image to Gallery
    function downloadQrisImage() {
        let canvasOrImg = null;
        let filename = 'QRIS_TokoKopiSembilan_{{ $order->order_number }}.png';

        if (window.qrisMode === 'dynamic') {
            const container = document.getElementById('qris-code-target');
            canvasOrImg = container.querySelector('canvas') || container.querySelector('img');
        } else {
            canvasOrImg = document.querySelector('#static-qris-card img');
        }

        if (!canvasOrImg) {
            alert('Gambar QRIS sedang disiapkan, silakan coba beberapa detik lagi.');
            return;
        }

        let dataUrl = '';
        if (canvasOrImg.tagName.toLowerCase() === 'canvas') {
            dataUrl = canvasOrImg.toDataURL('image/png');
        } else {
            dataUrl = canvasOrImg.src;
        }

        const link = document.createElement('a');
        link.href = dataUrl;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // 1-Hour Expiry Countdown Timer & Overlay Handler
    function startQrisCountdown() {
        const timerElem = document.getElementById('qris-countdown-text');
        if (!timerElem) return;

        function updateTimer() {
            const now = new Date().getTime();
            const distance = window.QRIS_EXPIRES_AT - now;

            if (distance <= 0) {
                timerElem.textContent = 'EXPIRED';
                const badge = document.getElementById('qris-timer-badge');
                if (badge) {
                    badge.className = 'bg-rose-50 border border-rose-200 text-rose-800 text-[10px] font-mono px-3 py-1 flex items-center gap-1.5 font-bold';
                }

                // Show Expiry Overlay when 1 hour passes
                const qrisCard = document.querySelector('.qris-card');
                if (qrisCard && !document.getElementById('qris-expired-overlay')) {
                    const isEn = (document.documentElement.lang === 'en' || (window.CURRENT_LANG && window.CURRENT_LANG === 'en'));
                    const overlay = document.createElement('div');
                    overlay.id = 'qris-expired-overlay';
                    overlay.className = 'absolute inset-0 bg-white/95 backdrop-blur-xs flex flex-col items-center justify-center p-6 text-center z-20 border border-rose-200 space-y-3';
                    overlay.innerHTML = `
                        <span class="material-symbols-outlined text-rose-500 text-4xl">running_with_errors</span>
                        <div class="space-y-1">
                            <h4 class="font-display text-lg font-bold text-rose-900 uppercase tracking-wider">${isEn ? 'Order Expired' : 'Waktu Pembayaran Habis'}</h4>
                            <p class="font-sans text-xs text-neutral-600 max-w-xs mx-auto leading-relaxed">${isEn ? 'The 1-hour QRIS payment window has expired. Please place a new order.' : 'Masa berlaku QRIS (1 jam) telah habis. Silakan buat pesanan baru.'}</p>
                        </div>
                        <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 bg-[#121212] text-white text-xs font-bold uppercase tracking-widest px-6 py-3 transition-all hover:bg-neutral-800">
                            ${isEn ? 'Shop Coffee' : 'Belanja Kopi Lagi'}
                        </a>
                    `;
                    qrisCard.style.position = 'relative';
                    qrisCard.appendChild(overlay);
                }
                return;
            }

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const h = hours < 10 ? '0' + hours : hours;
            const m = minutes < 10 ? '0' + minutes : minutes;
            const s = seconds < 10 ? '0' + seconds : seconds;

            timerElem.textContent = `${h}:${m}:${s}`;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    }

    // Toggle Dynamic vs Static Mode (Clean theme icons & no underline)
    function toggleQrisMode() {
        const dynamicCard = document.getElementById('dynamic-qris-card');
        const staticCard = document.getElementById('static-qris-card');
        const toggleIcon = document.getElementById('qris-toggle-icon');
        const toggleLabel = document.getElementById('qris-toggle-label');
        const isEn = (document.documentElement.lang === 'en' || (window.CURRENT_LANG && window.CURRENT_LANG === 'en'));

        if (window.qrisMode === 'dynamic') {
            window.qrisMode = 'static';
            dynamicCard.classList.add('hidden');
            staticCard.classList.remove('hidden');
            if (toggleIcon) toggleIcon.textContent = 'bolt';
            if (toggleLabel) {
                toggleLabel.textContent = isEn 
                    ? 'Switch back to Dynamic QRIS (Auto Locked Amount)' 
                    : 'Kembalikan ke QRIS Dinamis (Nominal Otomatis)';
            }
        } else {
            window.qrisMode = 'dynamic';
            staticCard.classList.add('hidden');
            dynamicCard.classList.remove('hidden');
            if (toggleIcon) toggleIcon.textContent = 'sync';
            if (toggleLabel) {
                toggleLabel.textContent = isEn 
                    ? 'Having scan issues? Switch to Manual Static QRIS' 
                    : 'Bermasalah saat scan? Tampilkan QRIS Statis Manual';
            }
        }
    }

    // Initialize on DOMContentLoaded
    document.addEventListener('DOMContentLoaded', () => {
        buildWALink();
        initDynamicQris();
        startQrisCountdown();
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endsection
