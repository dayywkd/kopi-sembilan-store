@extends('layouts.app')

@section('title', 'Order Tracking — ' . $order->transaction_id . ' | Toko Kopi Sembilan')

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

    /* Timeline connector */
    .phase-connector {
        width: 1px;
        flex-shrink: 0;
    }
    .phase-connector.done      { background: #121212; }
    .phase-connector.active    { background: linear-gradient(to bottom, #121212, rgba(18,18,18,0.05)); }
    .phase-connector.pending   { background: rgba(18,18,18,0.08); }

    /* Phase dot */
    .phase-dot {
        width: 10px;
        height: 10px;
        flex-shrink: 0;
    }
    .phase-dot.done    { background: #121212; }
    .phase-dot.active  { background: #121212; animation: dot-pulse 1.8s ease-in-out infinite; }
    .phase-dot.pending { background: transparent; border: 1px solid #E5E7EB; }

    @keyframes dot-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(18, 18, 18, 0.5); }
        50%       { box-shadow: 0 0 0 6px rgba(18, 18, 18, 0); }
    }

    /* Current badge */
    @keyframes badge-blink {
        0%, 100% { opacity: 1; }
        50%       { opacity: 0.5; }
    }
    .current-badge {
        animation: badge-blink 2.5s ease-in-out infinite;
    }
</style>
@endsection

@section('content')
@php
    /**
     * Status urutan:
     * 0 = Awaiting Payment
     * 1 = Paid
     * 2 = Packing
     * 3 = Shipped
     * 4 = Delivered
     *
     * Cara baca per fase:
     *   'done'    = statusIndex > faseIndex  → sudah lewat
     *   'active'  = statusIndex === faseIndex → sedang berlangsung
     *   'pending' = statusIndex < faseIndex  → belum sampai
     */
    $statusStr = (string) $order->status;
    $statusOrder = [
        'Awaiting Payment'      => 0,
        'Awaiting Verification' => 0,
        'Paid'                  => 1,
        'Packing'               => 2,
        'Shipped'               => 3,
        'Delivered'             => 4,
    ];
    $currentIdx = $statusOrder[$statusStr] ?? 0;

    // Helper closure: kembalikan class dot & connector berdasarkan indeks fase
    $phaseState = function(int $faseIdx) use ($currentIdx): string {
        if ($currentIdx > $faseIdx) return 'done';
        if ($currentIdx === $faseIdx) return 'active';
        return 'pending';
    };

    $isPickupOrder = ($order->courier === 'pickup') || (strpos(strtolower($order->shipping_address ?? ''), 'ambil di toko') !== false);
@endphp

<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-container-max mx-auto bg-white">

    @auth
        <div class="mb-6">
            <a href="{{ route('customer.dashboard') }}" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-neutral-400 hover:text-black transition-colors uppercase tracking-widest">
                <span class="material-symbols-outlined text-[14px]">arrow_back</span>
                {{ __trans('Kembali ke Dashboard', 'Back to Dashboard') }}
            </a>
        </div>
    @endauth

    @if (session('confirm_success'))
        <div class="mb-8 bg-green-50 border border-green-200 text-green-800 p-6 text-xs uppercase tracking-widest font-bold">
            {{ __trans(session('confirm_success'), (strpos(session('confirm_success'), 'berhasil') !== false ? 'Payment confirmation sent successfully. Awaiting admin verification.' : 'Payment confirmation received. Awaiting admin verification.')) }}
        </div>
    @endif

    {{-- ── Header dinamis berdasarkan status ──────────────────── --}}
    <section class="mb-stack-lg border-b border-[#E5E7EB] pb-8">
        <div class="grid grid-cols-12 items-end gap-4">
            <div class="col-span-12 md:col-span-8">
                @php
                    $headerLabel = match($statusStr) {
                        'Awaiting Payment'      => __trans('Menunggu Pembayaran', 'Awaiting Payment'),
                        'Awaiting Verification' => __trans('Menunggu Verifikasi', 'Awaiting Verification'),
                        'Paid'                  => __trans('Pembayaran Diterima', 'Payment Received'),
                        'Packing'               => $isPickupOrder ? __trans('Sedang Dipersiapkan', 'Preparing') : __trans('Sedang Dikemas', 'Packing & Prep'),
                        'Shipped'               => $isPickupOrder ? __trans('Siap Diambil', 'Ready for Pickup') : __trans('Dalam Pengiriman', 'In Transit'),
                        'Delivered'             => $isPickupOrder ? __trans('Pesanan Telah Diambil', 'Picked Up') : __trans('Pesanan Tiba', 'Delivered'),
                        default                 => __trans('Pesanan Dikonfirmasi', 'Order Confirmed'),
                    };
                    $headerTitle = match($statusStr) {
                        'Awaiting Payment'      => 'Awaiting Payment',
                        'Awaiting Verification' => 'Awaiting Verification',
                        'Paid'                  => 'Paid — In Roast',
                        'Packing'               => 'Packing & Prep',
                        'Shipped'               => $isPickupOrder ? 'Ready For Pickup' : 'On The Way',
                        'Delivered'             => $isPickupOrder ? 'Picked Up' : 'Delivered',
                        default                 => 'Order Confirmed',
                    };
                    $headerColor = match($statusStr) {
                        'Awaiting Payment'      => 'text-[#5B5B5B]',
                        'Awaiting Verification' => 'text-amber-600',
                        'Paid'                  => 'text-[#000000]',
                        'Packing'               => 'text-[#5B5B5B]',
                        'Shipped'               => 'text-[#000000]',
                        'Delivered'             => 'text-[#000000]',
                        default                 => 'text-neutral-500',
                    };
                @endphp
                <span class="label-tiny {{ $headerColor }} font-bold tracking-widest block mb-2">
                    ● &nbsp;{{ $headerLabel }} — #{{ $order->transaction_id }}
                </span>
                <h1 class="font-display text-5xl md:text-7xl uppercase italic leading-none text-[#121212]">
                    {{ $headerTitle }}
                </h1>
            </div>
            <div class="col-span-12 md:col-span-4 md:text-right">
                <p class="font-sans text-neutral-500 text-sm max-w-xs md:ml-auto leading-relaxed">
                    @if ($statusStr === 'Awaiting Payment')
                        {{ __trans('Segera selesaikan pembayaran agar pesanan Anda diproses.', 'Please complete payment so your order can be processed.') }}
                    @elseif ($statusStr === 'Awaiting Verification')
                        {{ __trans('Konfirmasi pembayaran Anda telah kami terima dan sedang diverifikasi oleh admin.', 'Your payment confirmation has been received and is being verified by admin.') }}
                    @elseif ($statusStr === 'Paid')
                        {{ __trans('Pembayaran terverifikasi. Pesanan Anda masuk antrian pengemasan.', 'Payment verified. Your order is queued for packing.') }}
                    @elseif ($statusStr === 'Packing')
                        {{ $isPickupOrder ? __trans('Pesanan Anda sedang dipersiapkan untuk Anda ambil di roastery kami.', 'Your order is being prepared for pickup at our roastery.') : __trans('Pesanan Anda sedang dikemas dengan rapi oleh tim kami.', 'Your order is being packed carefully by our team.') }}
                    @elseif ($statusStr === 'Shipped')
                        {{ $isPickupOrder ? __trans('Pesanan Anda telah siap di roastery Tuban. Silakan ambil langsung di toko kami.', 'Your order is ready at Tuban roastery. Please pick it up at our store.') : __trans('Paket Anda telah diserahkan ke kurir dan sedang dalam perjalanan.', 'Your package has been handed over to courier and is on its way.') }}
                    @else
                        {{ $isPickupOrder ? __trans('Pesanan telah diambil langsung di toko. Terima kasih dan selamat menikmati!', 'Order picked up at store. Thank you and enjoy your coffee!') : __trans('Paket telah tiba. Nikmati kopi terbaik Anda!', 'Package delivered. Enjoy your finest coffee!') }}
                    @endif
                </p>
            </div>
        </div>
    </section>

    {{-- ── Banner Belum Bayar / Dalam Perjalanan / Selesai ── --}}
    @if ($statusStr === 'Awaiting Payment')
    <section class="mb-10">
        <div class="bg-brand-cream border border-brand-accent/20 p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-brand-accent text-[28px] flex-shrink-0">pending_actions</span>
                <div>
                    <p class="label-tiny text-brand-accent mb-1">{{ __trans('Pesanan Menunggu Pembayaran', 'Order Awaiting Payment') }}</p>
                    <p class="font-sans text-sm text-brand-accent leading-relaxed">
                        {{ __trans('Selesaikan pembayaran dan upload bukti transfer agar pesanan Anda dapat segera disiapkan.', 'Please complete payment and upload receipt proof so your order can be prepared.') }}
                    </p>
                </div>
            </div>
            <a href="{{ route('order.payment', $order->uuid) }}"
               class="inline-flex items-center gap-2 bg-[#121212] text-white hover:bg-black font-bold text-xs uppercase tracking-widest px-6 py-3.5 transition-all flex-shrink-0">
                <span>{{ __trans('Halaman Pembayaran', 'Payment Page') }}</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>
    </section>
    @elseif ($statusStr === 'Awaiting Verification')
    <section class="mb-10">
        <div class="bg-amber-50 border border-amber-200 p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-amber-600 text-[28px] flex-shrink-0">hourglass_top</span>
                <div>
                    <p class="label-tiny text-amber-700 mb-1">{{ __trans('Menunggu Verifikasi Admin', 'Awaiting Admin Verification') }}</p>
                    <p class="font-sans text-sm text-amber-800 leading-relaxed">
                        {{ __trans('Konfirmasi pembayaran telah dikirim. Tim admin kami sedang mengonfirmasi transfer Anda.', 'Payment confirmation sent. Our admin team is confirming your transfer.') }}
                    </p>
                </div>
            </div>
            <a href="https://wa.me/628132869806?text={{ urlencode('Halo Admin Toko Kopi Sembilan, saya ingin mengecek verifikasi pembayaran untuk Order ID: #' . $order->transaction_id) }}" 
               target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-[#25D366] text-white hover:bg-[#128C7E] font-bold text-xs uppercase tracking-widest px-6 py-3.5 transition-all flex-shrink-0 shadow-sm">
                <svg class="fill-current" style="width:14px;height:14px;" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.498 1.452 5.43 1.453 5.414 0 9.82-4.402 9.823-9.817.002-2.624-1.02-5.09-2.88-6.953-1.862-1.863-4.33-2.887-6.954-2.889-5.422 0-9.827 4.404-9.831 9.82-.001 1.943.506 3.841 1.47 5.509l-.965 3.526 3.61-.947zm11.231-6.793c-.302-.152-1.791-.883-2.073-.985-.282-.102-.489-.152-.696.152-.207.304-.799.985-.979 1.187-.18.203-.361.228-.663.077-1.127-.565-1.928-1.01-2.697-2.327-.2-.343.2-.319.574-1.066.06-.122.03-.228-.015-.319-.045-.091-.489-1.18-.671-1.616-.177-.428-.356-.369-.489-.376-.127-.007-.272-.008-.418-.008-.145 0-.382.054-.582.273-.2.22-.763.746-.763 1.82 0 1.073.782 2.107.891 2.254.11.147 1.54 2.349 3.729 3.291.52.224.926.358 1.242.459.522.167 1.002.143 1.379.087.42-.063 1.291-.527 1.472-1.034.18-.506.18-.94.127-1.034-.053-.09-.203-.152-.505-.304z"/>
                </svg>
                <span>{{ __trans('Hubungi Admin WA', 'Contact Admin via WA') }}</span>
            </a>
        </div>
    </section>
    @elseif ($statusStr === 'Shipped')
    <section class="mb-10">
        <div class="bg-brand-cream border border-brand-accent/20 p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-brand-accent text-[28px] flex-shrink-0">
                    {{ $isPickupOrder ? 'store' : 'local_shipping' }}
                </span>
                <div>
                    <p class="label-tiny text-brand-accent mb-1">{{ $isPickupOrder ? __trans('Pesanan Siap Diambil', 'Order Ready for Pickup') : __trans('Pesanan Dalam Pengiriman', 'Order In Transit') }}</p>
                    <p class="font-sans text-sm text-brand-accent leading-relaxed">
                        @if ($isPickupOrder)
                            {{ __trans('Biji kopi Anda telah siap di Toko Kopi Sembilan Kutorejo, Tuban. Silakan tunjukkan Order ID ini kepada kasir.', 'Your coffee is ready at Toko Kopi Sembilan Kutorejo, Tuban. Show this Order ID to cashier.') }}
                        @else
                            {{ __trans('Paket Anda sedang dibawa oleh kurir ekspedisi. Jika sudah menerima barang, silakan konfirmasi penerimaan di bawah.', 'Your package is with the courier. If received, please confirm completion below.') }}
                        @endif
                    </p>
                </div>
            </div>
            <form action="{{ route('order.complete', $order->uuid) }}" method="POST">
                @csrf
                <button type="submit" class="group flex items-center justify-center gap-2.5 bg-[#121212] text-white hover:bg-black font-bold text-xs uppercase tracking-widest px-6 py-3.5 transition-all flex-shrink-0 cursor-pointer shadow-sm">
                    <span class="material-symbols-outlined text-[18px] text-neutral-300 transition-colors duration-300 group-hover:text-white">done_all</span>
                    <span>{{ $isPickupOrder ? __trans('Konfirmasi Pesanan Telah Diambil', 'Confirm Order Picked Up') : __trans('Konfirmasi Pesanan Tiba', 'Confirm Order Received') }}</span>
                </button>
            </form>
        </div>
    </section>
    @elseif ($statusStr === 'Delivered')
    <section class="mb-10">
        <div class="bg-brand-cream border border-brand-accent/20 p-6 flex items-center gap-5">
            <span class="material-symbols-outlined text-brand-accent text-[32px]">
                {{ $isPickupOrder ? 'storefront' : 'verified' }}
            </span>
            <div>
                <p class="label-tiny text-brand-accent mb-1">{{ __trans('Pesanan Selesai', 'Order Completed') }}</p>
                <p class="font-sans text-sm text-brand-accent leading-relaxed">
                    @if ($isPickupOrder)
                        {{ __trans('Pesanan telah diambil langsung di toko. Terima kasih telah mempercayai Toko Kopi Sembilan. Selamat menikmati!', 'Order picked up at store. Thank you for trusting Toko Kopi Sembilan. Enjoy!') }}
                    @else
                        {{ __trans('Paket telah tiba di tangan Anda. Terima kasih telah mempercayai Toko Kopi Sembilan. Selamat menikmati!', 'Package has arrived. Thank you for trusting Toko Kopi Sembilan. Enjoy!') }}
                    @endif
                </p>
            </div>
        </div>
    </section>
    @endif

    {{-- ── Main Grid ────────────────────────────────────────────── --}}
    <section class="grid grid-cols-12 gap-gutter">

        {{-- LEFT: Timeline Status ──────────────────────────────── --}}
        <div class="col-span-12 lg:col-span-5 border-b lg:border-b-0 lg:border-r border-[#E5E7EB] pb-12 lg:pb-0 lg:pr-12">
            <h2 class="label-tiny text-neutral-500 mb-10 font-bold">{{ __trans('Status Pesanan', 'Order Status Timeline') }}</h2>

            @php
                $phase4Label = $isPickupOrder ? __trans('Siap Diambil', 'Ready for Pickup') : __trans('Dalam Pengiriman', 'In Transit');
                $phase4DescDone = $isPickupOrder ? __trans('Pesanan siap diambil di toko.', 'Order ready for store pickup.') : __trans('Paket telah diserahkan ke kurir.', 'Package handed over to courier.');
                $phase4DescActive = $isPickupOrder ? __trans('Pesanan siap diambil di toko. Silakan kunjungi Roastery kami.', 'Order ready at store. Please visit our roastery.') : __trans('Paket sedang dalam perjalanan menuju alamat Anda.', 'Package is en route to your address.');
                $phase4DescPending = $isPickupOrder ? __trans('Pesanan belum siap diambil.', 'Order not ready for pickup.') : __trans('Paket belum dikirim.', 'Package not shipped yet.');
                $phase4Icon = $isPickupOrder ? 'store' : 'local_shipping';

                $phase5Label = $isPickupOrder ? __trans('Pesanan Diambil', 'Order Picked Up') : __trans('Pesanan Tiba', 'Order Delivered');
                $phase5DescDone = $isPickupOrder ? __trans('Pesanan telah diambil oleh pelanggan. Terima kasih!', 'Order picked up by customer. Thank you!') : __trans('Paket telah diterima. Terima kasih!', 'Package delivered. Thank you!');
                $phase5DescActive = $isPickupOrder ? __trans('Pesanan telah diambil oleh pelanggan!', 'Order picked up by customer!') : __trans('Paket telah tiba di tangan Anda!', 'Package has arrived at your address!');
                $phase5DescPending = $isPickupOrder ? __trans('Belum diambil.', 'Not picked up yet.') : __trans('Belum tiba.', 'Not delivered yet.');
                $phase5Icon = $isPickupOrder ? 'check_circle' : 'home';

                $phases = [
                    [
                        'idx'   => 0,
                        'num'   => '01',
                        'label' => __trans('Order Diterima', 'Order Received'),
                        'desc_done'    => \Illuminate\Support\Carbon::parse($order->created_at)->timezone('Asia/Jakarta')->format('d M Y — H:i'),
                        'desc_active'  => __trans('Pesanan baru saja dibuat. Menunggu pembayaran.', 'Order placed. Awaiting payment.'),
                        'desc_pending' => __trans('Order belum diterima.', 'Order not received yet.'),
                        'icon'  => 'receipt_long',
                    ],
                    [
                        'idx'   => 1,
                        'num'   => '02',
                        'label' => __trans('Pembayaran Terverifikasi', 'Payment Verified'),
                        'desc_done'    => __trans('Lunas via ', 'Paid via ') . $order->payment_method,
                        'desc_active'  => __trans('Pembayaran baru saja dikonfirmasi. Pesanan masuk antrian penyiapan.', 'Payment confirmed. Order queued for packing.'),
                        'desc_pending' => $statusStr === 'Awaiting Verification' ? __trans('Menunggu verifikasi pembayaran oleh admin.', 'Awaiting admin payment verification.') : __trans('Menunggu konfirmasi pembayaran.', 'Awaiting payment confirmation.'),
                        'icon'  => 'verified',
                    ],
                    [
                        'idx'   => 2,
                        'num'   => '03',
                        'label' => $isPickupOrder ? __trans('Penyiapan & Persiapan', 'Preparation & Pickup') : __trans('Pengemasan & Penyiapan', 'Packing & Preparation'),
                        'desc_done'    => $isPickupOrder ? __trans('Persiapan selesai.', 'Preparation completed.') : __trans('Pengemasan dan penyiapan selesai.', 'Packing & preparation completed.'),
                        'desc_active'  => __trans('Pesanan sedang dikemas dan dipersiapkan oleh tim toko kami.', 'Order is being packed and prepared by our store team.'),
                        'desc_pending' => $isPickupOrder ? __trans('Menunggu proses penyiapan.', 'Awaiting preparation.') : __trans('Menunggu pengemasan & penyiapan.', 'Awaiting packing & preparation.'),
                        'icon'  => 'inventory_2',
                    ],
                    [
                        'idx'   => 3,
                        'num'   => '04',
                        'label' => $phase4Label,
                        'desc_done'    => $phase4DescDone,
                        'desc_active'  => $phase4DescActive,
                        'desc_pending' => $phase4DescPending,
                        'icon'  => $phase4Icon,
                    ],
                    [
                        'idx'   => 4,
                        'num'   => '05',
                        'label' => $phase5Label,
                        'desc_done'    => $phase5DescDone,
                        'desc_active'  => $phase5DescActive,
                        'desc_pending' => $phase5DescPending,
                        'icon'  => $phase5Icon,
                    ],
                ];
            @endphp

            <div class="relative">
                @foreach ($phases as $phase)
                    @php
                        $state = $phaseState($phase['idx']);
                        $isLast = $phase['idx'] === count($phases) - 1;

                        // Tentukan deskripsi
                        $desc = match($state) {
                            'done'   => $phase['desc_done'],
                            'active' => $phase['desc_active'],
                            default  => $phase['desc_pending'],
                        };
                    @endphp

                    <div class="flex items-start">
                        {{-- Dot + Connector --}}
                        <div class="flex flex-col items-center mr-5" style="width:10px;">
                            <div class="phase-dot {{ $state }}"></div>
                            @if (!$isLast)
                                <div class="phase-connector {{ $state }}" style="height:80px; margin-top:4px;"></div>
                            @endif
                        </div>

                        {{-- Content --}}
                        <div class="pb-8 flex-grow {{ $isLast ? 'pb-0' : '' }}">
                            {{-- Current badge --}}
                            @if ($state === 'active')
                                <span class="current-badge inline-flex items-center gap-1 bg-brand-cream text-brand-accent border border-brand-accent/20 px-2 py-0.5 mb-2 label-tiny text-[9px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-accent inline-block animate-pulse"></span>
                                    {{ __trans('FASE SAAT INI', 'CURRENT PHASE') }}
                                </span>
                            @endif

                            <div class="flex items-center gap-2 mb-1">
                                <span class="material-symbols-outlined text-[14px] {{ $state === 'done' ? 'text-brand-accent' : ($state === 'active' ? 'text-brand-accent' : 'text-neutral-300') }}">
                                    {{ $state === 'done' ? 'check_circle' : $phase['icon'] }}
                                </span>
                                <p class="label-tiny font-bold {{ $state === 'done' ? 'text-neutral-600' : ($state === 'active' ? 'text-[#121212]' : 'text-neutral-300') }}">
                                    {{ $phase['num'] }}. {{ $phase['label'] }}
                                </p>
                            </div>
                            <p class="font-sans text-xs leading-relaxed ml-5 {{ $state === 'active' ? 'text-neutral-700' : ($state === 'done' ? 'text-neutral-500' : 'text-neutral-400') }}">
                                {{ $desc }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Progress bar --}}
            <div class="mt-8 pt-8 border-t border-[#E5E7EB]">
                <div class="flex justify-between label-tiny text-[9px] text-neutral-400 mb-2">
                    <span>{{ __trans('Progress', 'Progress') }}</span>
                    <span>{{ round(($currentIdx / 4) * 100) }}%</span>
                </div>
                <div class="w-full bg-neutral-100 h-0.5">
                    <div class="h-0.5 bg-[#121212] transition-all duration-700"
                         style="width: {{ round(($currentIdx / 4) * 100) }}%"></div>
                </div>
                <p class="label-tiny text-[9px] text-neutral-400 mt-2">
                    {{ __trans('Fase ' . ($currentIdx + 1) . ' dari 5', 'Phase ' . ($currentIdx + 1) . ' of 5') }}
                </p>
            </div>

            @php
                $trackingEventsList = is_array($order->tracking_events) ? $order->tracking_events : (is_string($order->tracking_events) ? json_decode($order->tracking_events, true) : []);
                $formatEventDate = function ($evt) {
                    if (is_string($evt)) return 'Update Kurir';
                    $rawDate = $evt['datetime'] ?? $evt['timestamp'] ?? $evt['created_at'] ?? $evt['updated_at'] ?? null;
                    if (!$rawDate) return 'Update Kurir';
                    try {
                        return \Illuminate\Support\Carbon::parse($rawDate)->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';
                    } catch (\Throwable $e) {
                        return 'Update Kurir';
                    }
                };
            @endphp
            @if (!$isPickupOrder && !empty($order->tracking_number))
                <div class="mt-10 pt-8 border-t border-[#E5E7EB]">
                    <div class="bg-white border border-[#E5E7EB] p-6 shadow-sm">
                        {{-- Header Tracking --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-[#E5E7EB]">
                            <div>
                                <span class="label-tiny text-[9px] text-neutral-400 block mb-1 font-bold">{{ __trans('Riwayat Perjalanan Ekspedisi', 'Courier Live Tracking') }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="font-sans text-sm font-bold text-[#121212]">{{ $order->courier_display }}</span>
                                    <span class="text-neutral-300">·</span>
                                    <span class="font-mono text-xs text-neutral-700 select-all font-semibold" id="tracking-num-text">{{ $order->tracking_number }}</span>
                                    <button type="button" 
                                            onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}'); this.innerText = 'Tersalin!'; setTimeout(() => this.innerText = 'Salin', 2000);"
                                            class="label-tiny text-[9px] text-brand-accent hover:underline uppercase font-bold cursor-pointer ml-1">
                                        Salin
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('order.tracking', ['uuid' => $order->uuid, 'refresh_tracking' => 1]) }}" 
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-neutral-100 hover:bg-neutral-200 text-[#121212] text-[10px] font-bold uppercase tracking-wider transition-all border border-neutral-200">
                                    <span class="material-symbols-outlined text-[14px]">refresh</span>
                                    <span>{{ __trans('Perbarui Data', 'Refresh') }}</span>
                                </a>
                            </div>
                        </div>

                        {{-- Timeline Events --}}
                        <div class="pt-6">
                            @if (!empty($trackingEventsList) && is_array($trackingEventsList))
                                @php
                                    $reversedEvents = array_values(array_reverse($trackingEventsList));
                                    $totalEvt = count($reversedEvents);
                                @endphp
                                <div class="relative pl-6 space-y-6 before:absolute before:left-[7px] before:top-2 before:bottom-2 before:w-[2px] before:bg-neutral-200">
                                    @foreach ($reversedEvents as $idx => $event)
                                        @php
                                            $isLatest = ($idx === 0);
                                            $eventStatus = is_array($event) ? ($event['status'] ?? $event['note'] ?? 'Update pengiriman') : $event;
                                            $eventNote = is_array($event) ? ($event['note'] ?? '') : '';
                                        @endphp
                                        <div class="relative flex flex-col gap-1">
                                            {{-- Bullet dot --}}
                                            <span class="absolute -left-6 top-1 flex h-4 w-4 items-center justify-center">
                                                @if ($isLatest)
                                                    <span class="absolute inline-flex h-3.5 w-3.5 animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-600"></span>
                                                @else
                                                    <span class="h-2 w-2 rounded-full bg-neutral-300"></span>
                                                @endif
                                            </span>

                                            {{-- Event Date & Time --}}
                                            <span class="label-tiny text-[9px] {{ $isLatest ? 'text-emerald-700 font-bold' : 'text-neutral-400' }}">
                                                {{ $formatEventDate($event) }}
                                            </span>

                                            {{-- Event Description --}}
                                            <p class="font-sans text-xs {{ $isLatest ? 'font-bold text-[#121212]' : 'text-neutral-600' }} leading-snug">
                                                {{ $eventStatus }}
                                            </p>

                                            {{-- Location / Note --}}
                                            @if ($eventNote && $eventNote !== $eventStatus)
                                                <p class="font-sans text-[11px] text-neutral-400">
                                                    {{ $eventNote }}
                                                </p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="bg-neutral-50 border border-neutral-100 p-4 text-center space-y-2">
                                    <span class="material-symbols-outlined text-[24px] text-neutral-400">local_shipping</span>
                                    <p class="font-sans text-xs text-neutral-600 font-semibold">
                                        {{ __trans('Nomor resi telah terdaftar.', 'Tracking number has been registered.') }}
                                    </p>
                                    <p class="font-sans text-[11px] text-neutral-400 max-w-md mx-auto leading-relaxed">
                                        {{ __trans('Riwayat perjalanan paket akan otomatis muncul di sini begitu kurir melakukan pemindaian (scan) pertama di agen/hub ekspedisi.', 'Live transit milestones will appear here as soon as the courier performs the first barcode scan.') }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- Footer sync info --}}
                        @if (!empty($order->tracking_synced_at))
                            <div class="mt-6 pt-3 border-t border-neutral-100 flex justify-between items-center text-[9px] text-neutral-400 font-mono">
                                <span>Status: Real-Time Ekspedisi</span>
                                <span>Terakhir dicek: {{ \Illuminate\Support\Carbon::parse($order->tracking_synced_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- RIGHT: Order Detail ─────────────────────────────────── --}}
        <div class="col-span-12 lg:col-span-7 lg:pl-12 space-y-10">

            {{-- Items --}}
            <div class="space-y-6">
                <h2 class="label-tiny text-neutral-500 font-bold border-b border-[#E5E7EB] pb-3">{{ __trans('Produk Dipesan', 'Purchased Products') }}</h2>
                
                @if (session('review_success'))
                    <div class="mb-4 bg-green-50 border border-green-200 text-green-800 p-4 text-xs font-bold uppercase tracking-wider">
                        {{ session('review_success') }}
                    </div>
                @endif
                
                @if (session('review_error'))
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 p-4 text-xs font-bold uppercase tracking-wider">
                        {{ session('review_error') }}
                    </div>
                @endif

                @foreach ($order->items as $item)
                <div class="border-b border-[#E5E7EB] pb-6 last:border-b-0 last:pb-0">
                    <div class="flex gap-4 items-center">
                        <div class="w-16 h-20 bg-white border border-[#E5E7EB] overflow-hidden flex-shrink-0 flex items-center justify-center p-0.5">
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
                        <div class="flex-grow flex flex-col justify-between">
                            <div>
                                <h4 class="font-display text-sm uppercase italic leading-tight text-[#121212]">{{ $item->product_name }}</h4>
                                <p class="label-tiny text-[9px] text-neutral-400 mt-1">{{ $item->grind_size }} | QTY: {{ $item->quantity }}</p>
                            </div>
                            <span class="font-sans text-xs font-semibold mt-2 text-neutral-800">
                                Rp. {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    @if ($statusStr === 'Delivered' && $item->product)
                        @php
                            $existingReview = \App\Models\Review::where('order_id', $order->id)
                                ->where('product_id', $item->product_id)
                                ->first();
                        @endphp

                        @if ($existingReview)
                            <div class="mt-4 md:ml-20 bg-neutral-50 p-4 border border-[#E5E7EB] text-xs">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="label-tiny text-[9px] text-emerald-600 font-bold flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                        {{ __trans('Ulasan Terkirim', 'Review Submitted') }}
                                    </span>
                                    <div class="flex gap-0.5 text-brand-accent">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="material-symbols-outlined text-[14px] {{ $i <= $existingReview->rating ? 'fill-current' : 'text-neutral-300' }}" style="font-variation-settings: 'FILL' {{ $i <= $existingReview->rating ? 1 : 0 }}, 'wght' 200">star</span>
                                        @endfor
                                    </div>
                                </div>
                                @if ($existingReview->comment)
                                    <p class="font-sans text-neutral-600 italic">"{{ $existingReview->comment }}"</p>
                                @else
                                    <p class="font-sans text-neutral-400 italic">{{ __trans('Tanpa komentar.', 'No comment.') }}</p>
                                @endif
                            </div>
                        @else
                            <div class="mt-4 md:ml-20 bg-brand-cream p-4 border border-[#E5E7EB]">
                                <span class="label-tiny text-[9px] text-brand-accent font-bold block mb-2">{{ __trans('Tulis Ulasan untuk', 'Write Review for') }} {{ $item->product_name }}</span>
                                <form action="{{ route('product.review.store', $item->product_id) }}" method="POST" class="space-y-3">
                                    @csrf
                                    <input type="hidden" name="customer_name" value="{{ $order->first_name }} {{ $order->last_name }}">
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                                    
                                    <div class="flex items-center gap-3">
                                        <label class="label-tiny text-[8px] text-neutral-400 font-bold">Rating:</label>
                                        <div class="flex gap-1.5 rating-stars" data-item-id="{{ $item->id }}">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <button type="button" class="star-btn text-neutral-300 hover:text-brand-accent transition-colors" data-value="{{ $i }}" onclick="setRating({{ $item->id }}, {{ $i }})">
                                                    <span class="material-symbols-outlined text-[16px]">star</span>
                                                </button>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="rating-input-{{ $item->id }}" value="5">
                                    </div>

                                    <div class="flex gap-2">
                                        <input type="text" name="comment" class="flex-grow py-2 px-3 outline-none text-xs bg-white border border-[#E5E7EB] text-[#121212] focus:border-brand-accent" placeholder="{{ __trans('Tulis pendapat Anda tentang kopi ini...', 'Write your review about this coffee...') }}">
                                        <button type="submit" class="bg-brand-dark text-white px-4 py-2 text-[10px] font-bold uppercase tracking-wider hover:bg-brand-accent hover:border-brand-accent hover:text-white border border-brand-dark transition-all">
                                            Kirim
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    @endif
                </div>
                @endforeach
            </div>

            {{-- Totals --}}
            <div class="border-t border-[#E5E7EB] pt-8">
                @php
                    $hasDiscount = ($order->discount_amount > 0) || !empty($order->coupon_code);
                @endphp
                <div class="grid grid-cols-2 {{ $hasDiscount ? 'md:grid-cols-4' : 'md:grid-cols-3' }} gap-4 font-sans text-sm mb-8">
                    <div>
                        <span class="label-tiny text-neutral-400 block mb-2 font-bold">{{ __trans('Subtotal', 'Subtotal') }}</span>
                        <span class="font-semibold text-neutral-800">Rp. {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>

                    @if ($hasDiscount)
                    <div>
                        <span class="label-tiny text-emerald-600 block mb-2 font-bold flex items-center gap-1">
                            <span class="material-symbols-outlined text-[13px]">local_offer</span>
                            {{ __trans('Diskon Promo', 'Promo Discount') }}
                        </span>
                        <span class="font-bold text-emerald-600">
                            - Rp. {{ number_format($order->discount_amount ?? 0, 0, ',', '.') }}
                        </span>
                        @if ($order->coupon_code)
                            <span class="block text-[10px] text-emerald-700/80 font-mono mt-0.5">({{ $order->coupon_code }})</span>
                        @endif
                    </div>
                    @endif

                    <div>
                        <span class="label-tiny text-neutral-400 block mb-2 font-bold">{{ __trans('Ongkir', 'Shipping') }}</span>
                        <span class="font-semibold text-neutral-800">
                            @if ($order->shipping_cost == 0)
                                @if ($isPickupOrder)
                                    {{ __trans('GRATIS (Ambil di Toko)', 'FREE (Store Pickup)') }}
                                @else
                                    <span class="text-emerald-700 font-bold">{{ __trans('GRATIS (Promo Bebas Ongkir)', 'FREE (Free Shipping Promo)') }}</span>
                                @endif
                            @else
                                Rp. {{ number_format($order->shipping_cost, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>
                    <div>
                        <span class="label-tiny text-neutral-400 block mb-2 font-bold">{{ __trans('Total Dibayar', 'Total Paid') }}</span>
                        <span class="font-display text-base font-bold text-[#121212]">
                            Rp. {{ number_format($order->total_paid, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- Address, Courier, & Payment --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-t border-[#E5E7EB] pt-8 text-sm">
                    <div>
                        @if ($isPickupOrder)
                            <span class="label-tiny text-neutral-400 block mb-3 font-bold">{{ __trans('Informasi Pengambilan', 'Pickup Information') }}</span>
                            <address class="not-italic text-neutral-600 leading-relaxed font-sans text-sm">
                                <strong class="text-[#121212]">{{ $order->first_name }} {{ $order->last_name }}</strong><br>
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 border border-[#121212] bg-[#121212] text-white label-tiny text-[9px] font-bold mb-2">
                                    {{ __trans('Ambil di Toko (Local Pickup)', 'Store Pickup (Local Pickup)') }}
                                </span><br>
                                {{ __trans('Silakan ambil pesanan Anda langsung di:', 'Please pick up your order directly at:') }}<br>
                                <strong>Roastery Toko Kopi Sembilan</strong><br>
                                Tuban, Jawa Timur
                            </address>
                        @else
                            <span class="label-tiny text-neutral-400 block mb-3 font-bold">{{ __trans('Alamat Pengiriman', 'Delivery Address') }}</span>
                            <address class="not-italic text-neutral-600 leading-relaxed font-sans text-sm">
                                <strong class="text-[#121212]">{{ $order->first_name }} {{ $order->last_name }}</strong><br>
                                {{ $order->shipping_address }}<br>
                                {{ $order->city }}{{ $order->postal_code ? ', ' . $order->postal_code : '' }}
                            </address>
                        @endif

                        @php
                            $displayedNotes = $order->order_notes;
                            $displayedNotes = preg_replace('/^\[Kurir:[^\]]+\]\r?\n?/', '', $displayedNotes);
                            $displayedNotes = trim($displayedNotes);
                        @endphp
                        @if ($displayedNotes)
                        <div class="mt-4 p-4 bg-brand-cream border border-[#E5E7EB]">
                            <span class="label-tiny text-neutral-400 block mb-1 text-[9px] font-bold">{{ __trans('Catatan', 'Notes') }}</span>
                            <p class="font-sans text-neutral-500 text-xs italic">{{ $displayedNotes }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="space-y-5">
                        <div>
                            @if ($isPickupOrder)
                                <span class="label-tiny text-neutral-400 block mb-2 font-bold">{{ __trans('Metode Penerimaan', 'Pickup Method') }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-neutral-400">store</span>
                                    <p class="text-neutral-600 font-sans text-sm font-semibold">{{ __trans('Ambil di Toko (Local Pickup)', 'Store Pickup (Local Pickup)') }}</p>
                                </div>
                            @else
                                <span class="label-tiny text-neutral-400 block mb-2 font-bold">{{ __trans('Metode Pengiriman', 'Shipping Method') }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-neutral-400">local_shipping</span>
                                    <p class="text-neutral-600 font-sans text-sm font-semibold">
                                        {{ $order->courier_display }}
                                    </p>
                                </div>
                            @endif
                        </div>
                        @if ($order->tracking_number)
                        <div>
                            <span class="label-tiny text-neutral-400 block mb-2 font-bold">{{ __trans('Nomor Resi / Tracking Number', 'Tracking Number') }}</span>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-neutral-400">local_shipping</span>
                                <p class="text-neutral-600 font-sans text-sm font-semibold tracking-wider">{{ $order->tracking_number }}</p>
                            </div>
                        </div>
                        @endif
                        <div>
                            <span class="label-tiny text-neutral-400 block mb-2 font-bold">{{ __trans('Metode Pembayaran', 'Payment Method') }}</span>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-neutral-400">
                                    {{ $order->payment_method === 'QRIS' ? 'qr_code_2' : 'account_balance' }}
                                </span>
                                <p class="text-neutral-600 font-sans text-sm">{{ $order->payment_method }}</p>
                            </div>
                        </div>
                        <div>
                            <span class="label-tiny text-neutral-400 block mb-2 font-bold">{{ __trans('Status Pembayaran', 'Payment Status') }}</span>
                            @if ($statusStr === 'Awaiting Payment')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 border border-brand-accent/20 bg-brand-cream text-brand-accent label-tiny text-[9px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-accent animate-pulse"></span>
                                    {{ __trans('Belum Dibayar', 'Unpaid') }}
                                </span>
                            @elseif ($statusStr === 'Awaiting Verification')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 border border-amber-300 bg-amber-50 text-amber-700 label-tiny text-[9px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    {{ __trans('Menunggu Verifikasi', 'Awaiting Verification') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 border border-[#A7F3D0] bg-[#E2F9EB] text-[#121212] label-tiny text-[9px] font-bold">
                                    <span class="material-symbols-outlined text-[12px] text-green-700">check</span>
                                    {{ __trans('Lunas', 'Paid') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- CTA ke halaman pembayaran jika belum bayar --}}
            @if ($statusStr === 'Awaiting Payment')
            <div class="border-t border-[#E5E7EB] pt-8">
                <a href="{{ route('order.payment', $order->uuid) }}"
                   class="group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[20px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">payments</span>
                    <span>{{ __trans('Selesaikan Pembayaran', 'Complete Payment') }}</span>
                </a>
            </div>
            @endif

            <div class="border-t border-[#E5E7EB] pt-8 flex justify-center">
                <a href="{{ route('order.invoice.download', $order->uuid) }}?view=1" target="_blank"
                   class="group w-full sm:w-auto flex items-center justify-center gap-2.5 bg-[#121212] text-white px-8 py-3.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-brand-accent hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">print</span>
                    <span>{{ __trans('Cetak / Pratinjau Invoice', 'Print / Preview Invoice') }}</span>
                </a>
            </div>
        </div>

    </section>
</main>
@endsection

@section('scripts')
<script>
    function setRating(itemId, rating) {
        // Set the hidden input value
        const input = document.getElementById('rating-input-' + itemId);
        if (input) {
            input.value = rating;
        }
        
        // Update visual stars
        const starContainer = document.querySelector(`.rating-stars[data-item-id="${itemId}"]`);
        if (starContainer) {
            const buttons = starContainer.querySelectorAll('.star-btn');
            buttons.forEach(button => {
                const val = parseInt(button.getAttribute('data-value'));
                const icon = button.querySelector('.material-symbols-outlined');
                if (val <= rating) {
                    button.classList.remove('text-neutral-300');
                    button.classList.add('text-brand-accent');
                    if (icon) {
                        icon.style.fontVariationSettings = "'FILL' 1, 'wght' 200, 'GRAD' 0, 'opsz' 24";
                    }
                } else {
                    button.classList.remove('text-brand-accent');
                    button.classList.add('text-neutral-300');
                    if (icon) {
                        icon.style.fontVariationSettings = "'FILL' 0, 'wght' 200, 'GRAD' 0, 'opsz' 24";
                    }
                }
            });
        }
    }

    // Default set 5 stars visual
    document.addEventListener('DOMContentLoaded', () => {
        const ratingContainers = document.querySelectorAll('.rating-stars');
        ratingContainers.forEach(container => {
            const itemId = container.getAttribute('data-item-id');
            setRating(itemId, 5); // Default to 5 stars
        });
    });

    // ── Smart Auto-Polling (10s + Page Visibility API) ──
    let lastKnownStatus = "{{ $statusStr }}";
    const orderUuid = "{{ $order->uuid }}";
    let pollInterval = null;

    function checkOrderStatus() {
        if (document.hidden) return;

        fetch(`/order/${orderUuid}/status-json`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.status && data.status !== lastKnownStatus) {
                lastKnownStatus = data.status;
                window.location.reload();
            }
            if (data && data.is_completed) {
                stopPolling();
            }
        })
        .catch(() => {});
    }

    function startPolling() {
        if (!pollInterval && lastKnownStatus !== 'Delivered') {
            pollInterval = setInterval(checkOrderStatus, 10000);
        }
    }

    function stopPolling() {
        if (pollInterval) {
            clearInterval(pollInterval);
            pollInterval = null;
        }
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopPolling();
        } else {
            checkOrderStatus();
            startPolling();
        }
    });

    startPolling();
</script>
@endsection
