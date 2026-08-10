

<?php $__env->startSection('title', 'Order Tracking — ' . $order->transaction_id . ' | Toko Kopi Sembilan'); ?>

<?php $__env->startSection('styles'); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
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
?>

<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-container-max mx-auto bg-white">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
        <div class="mb-6">
            <a href="<?php echo e(route('customer.dashboard')); ?>" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-neutral-400 hover:text-black transition-colors uppercase tracking-widest">
                <span class="material-symbols-outlined text-[14px]">arrow_back</span>
                <?php echo e(__trans('Kembali ke Dashboard', 'Back to Dashboard')); ?>

            </a>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('confirm_success')): ?>
        <div class="mb-8 bg-green-50 border border-green-200 text-green-800 p-6 text-xs uppercase tracking-widest font-bold">
            <?php echo e(__trans(session('confirm_success'), (strpos(session('confirm_success'), 'berhasil') !== false ? 'Payment confirmation sent successfully. Awaiting admin verification.' : 'Payment confirmation received. Awaiting admin verification.'))); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <section class="mb-stack-lg border-b border-[#E5E7EB] pb-8">
        <div class="grid grid-cols-12 items-end gap-4">
            <div class="col-span-12 md:col-span-8">
                <?php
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
                ?>
                <span class="label-tiny <?php echo e($headerColor); ?> font-bold tracking-widest block mb-2">
                    ● &nbsp;<?php echo e($headerLabel); ?> — #<?php echo e($order->transaction_id); ?>

                </span>
                <h1 class="font-display text-5xl md:text-7xl uppercase italic leading-none text-[#121212]">
                    <?php echo e($headerTitle); ?>

                </h1>
            </div>
            <div class="col-span-12 md:col-span-4 md:text-right">
                <p class="font-sans text-neutral-500 text-sm max-w-xs md:ml-auto leading-relaxed">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusStr === 'Awaiting Payment'): ?>
                        <?php echo e(__trans('Segera selesaikan pembayaran agar pesanan Anda diproses.', 'Please complete payment so your order can be processed.')); ?>

                    <?php elseif($statusStr === 'Awaiting Verification'): ?>
                        <?php echo e(__trans('Konfirmasi pembayaran Anda telah kami terima dan sedang diverifikasi oleh admin.', 'Your payment confirmation has been received and is being verified by admin.')); ?>

                    <?php elseif($statusStr === 'Paid'): ?>
                        <?php echo e(__trans('Pembayaran terverifikasi. Pesanan Anda masuk antrian pengemasan.', 'Payment verified. Your order is queued for packing.')); ?>

                    <?php elseif($statusStr === 'Packing'): ?>
                        <?php echo e($isPickupOrder ? __trans('Pesanan Anda sedang dipersiapkan untuk Anda ambil di roastery kami.', 'Your order is being prepared for pickup at our roastery.') : __trans('Pesanan Anda sedang dikemas dengan rapi oleh tim kami.', 'Your order is being packed carefully by our team.')); ?>

                    <?php elseif($statusStr === 'Shipped'): ?>
                        <?php echo e($isPickupOrder ? __trans('Pesanan Anda telah siap di roastery Tuban. Silakan ambil langsung di toko kami.', 'Your order is ready at Tuban roastery. Please pick it up at our store.') : __trans('Paket Anda telah diserahkan ke kurir dan sedang dalam perjalanan.', 'Your package has been handed over to courier and is on its way.')); ?>

                    <?php else: ?>
                        <?php echo e($isPickupOrder ? __trans('Pesanan telah diambil langsung di toko. Terima kasih dan selamat menikmati!', 'Order picked up at store. Thank you and enjoy your coffee!') : __trans('Paket telah tiba. Nikmati kopi terbaik Anda!', 'Package delivered. Enjoy your finest coffee!')); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            </div>
        </div>
    </section>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusStr === 'Awaiting Payment'): ?>
    <section class="mb-10">
        <div class="bg-brand-cream border border-brand-accent/20 p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-brand-accent text-[28px] flex-shrink-0">pending_actions</span>
                <div>
                    <p class="label-tiny text-brand-accent mb-1"><?php echo e(__trans('Pesanan Menunggu Pembayaran', 'Order Awaiting Payment')); ?></p>
                    <p class="font-sans text-sm text-brand-accent leading-relaxed">
                        <?php echo e(__trans('Selesaikan pembayaran dan upload bukti transfer agar pesanan Anda dapat segera disiapkan.', 'Please complete payment and upload receipt proof so your order can be prepared.')); ?>

                    </p>
                </div>
            </div>
            <a href="<?php echo e(route('order.payment', $order->uuid)); ?>"
               class="inline-flex items-center gap-2 bg-[#121212] text-white hover:bg-black font-bold text-xs uppercase tracking-widest px-6 py-3.5 transition-all flex-shrink-0">
                <span><?php echo e(__trans('Halaman Pembayaran', 'Payment Page')); ?></span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>
    </section>
    <?php elseif($statusStr === 'Awaiting Verification'): ?>
    <section class="mb-10">
        <div class="bg-amber-50 border border-amber-200 p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-amber-600 text-[28px] flex-shrink-0">hourglass_top</span>
                <div>
                    <p class="label-tiny text-amber-700 mb-1"><?php echo e(__trans('Menunggu Verifikasi Admin', 'Awaiting Admin Verification')); ?></p>
                    <p class="font-sans text-sm text-amber-800 leading-relaxed">
                        <?php echo e(__trans('Konfirmasi pembayaran telah dikirim. Tim admin kami sedang mengonfirmasi transfer Anda.', 'Payment confirmation sent. Our admin team is confirming your transfer.')); ?>

                    </p>
                </div>
            </div>
            <a href="https://wa.me/628132869806?text=<?php echo e(urlencode('Halo Admin Toko Kopi Sembilan, saya ingin mengecek verifikasi pembayaran untuk Order ID: #' . $order->transaction_id)); ?>" 
               target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-[#25D366] text-white hover:bg-[#128C7E] font-bold text-xs uppercase tracking-widest px-6 py-3.5 transition-all flex-shrink-0 shadow-sm">
                <svg class="fill-current" style="width:14px;height:14px;" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.498 1.452 5.43 1.453 5.414 0 9.82-4.402 9.823-9.817.002-2.624-1.02-5.09-2.88-6.953-1.862-1.863-4.33-2.887-6.954-2.889-5.422 0-9.827 4.404-9.831 9.82-.001 1.943.506 3.841 1.47 5.509l-.965 3.526 3.61-.947zm11.231-6.793c-.302-.152-1.791-.883-2.073-.985-.282-.102-.489-.152-.696.152-.207.304-.799.985-.979 1.187-.18.203-.361.228-.663.077-1.127-.565-1.928-1.01-2.697-2.327-.2-.343.2-.319.574-1.066.06-.122.03-.228-.015-.319-.045-.091-.489-1.18-.671-1.616-.177-.428-.356-.369-.489-.376-.127-.007-.272-.008-.418-.008-.145 0-.382.054-.582.273-.2.22-.763.746-.763 1.82 0 1.073.782 2.107.891 2.254.11.147 1.54 2.349 3.729 3.291.52.224.926.358 1.242.459.522.167 1.002.143 1.379.087.42-.063 1.291-.527 1.472-1.034.18-.506.18-.94.127-1.034-.053-.09-.203-.152-.505-.304z"/>
                </svg>
                <span><?php echo e(__trans('Hubungi Admin WA', 'Contact Admin via WA')); ?></span>
            </a>
        </div>
    </section>
    <?php elseif($statusStr === 'Shipped'): ?>
    <section class="mb-10">
        <div class="bg-brand-cream border border-brand-accent/20 p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-brand-accent text-[28px] flex-shrink-0">
                    <?php echo e($isPickupOrder ? 'store' : 'local_shipping'); ?>

                </span>
                <div>
                    <p class="label-tiny text-brand-accent mb-1"><?php echo e($isPickupOrder ? __trans('Pesanan Siap Diambil', 'Order Ready for Pickup') : __trans('Pesanan Dalam Pengiriman', 'Order In Transit')); ?></p>
                    <p class="font-sans text-sm text-brand-accent leading-relaxed">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPickupOrder): ?>
                            <?php echo e(__trans('Biji kopi Anda telah siap di Toko Kopi Sembilan Kutorejo, Tuban. Silakan tunjukkan Order ID ini kepada kasir.', 'Your coffee is ready at Toko Kopi Sembilan Kutorejo, Tuban. Show this Order ID to cashier.')); ?>

                        <?php else: ?>
                            <?php echo e(__trans('Paket Anda sedang dibawa oleh kurir ekspedisi. Jika sudah menerima barang, silakan konfirmasi penerimaan di bawah.', 'Your package is with the courier. If received, please confirm completion below.')); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
            </div>
            <form action="<?php echo e(route('order.complete', $order->uuid)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="group flex items-center justify-center gap-2.5 bg-[#121212] text-white hover:bg-black font-bold text-xs uppercase tracking-widest px-6 py-3.5 transition-all flex-shrink-0 cursor-pointer shadow-sm">
                    <span class="material-symbols-outlined text-[18px] text-neutral-300 transition-colors duration-300 group-hover:text-white">done_all</span>
                    <span><?php echo e($isPickupOrder ? __trans('Konfirmasi Pesanan Telah Diambil', 'Confirm Order Picked Up') : __trans('Konfirmasi Pesanan Tiba', 'Confirm Order Received')); ?></span>
                </button>
            </form>
        </div>
    </section>
    <?php elseif($statusStr === 'Delivered'): ?>
    <section class="mb-10">
        <div class="bg-brand-cream border border-brand-accent/20 p-6 flex items-center gap-5">
            <span class="material-symbols-outlined text-brand-accent text-[32px]">
                <?php echo e($isPickupOrder ? 'storefront' : 'verified'); ?>

            </span>
            <div>
                <p class="label-tiny text-brand-accent mb-1"><?php echo e(__trans('Pesanan Selesai', 'Order Completed')); ?></p>
                <p class="font-sans text-sm text-brand-accent leading-relaxed">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPickupOrder): ?>
                        <?php echo e(__trans('Pesanan telah diambil langsung di toko. Terima kasih telah mempercayai Toko Kopi Sembilan. Selamat menikmati!', 'Order picked up at store. Thank you for trusting Toko Kopi Sembilan. Enjoy!')); ?>

                    <?php else: ?>
                        <?php echo e(__trans('Paket telah tiba di tangan Anda. Terima kasih telah mempercayai Toko Kopi Sembilan. Selamat menikmati!', 'Package has arrived. Thank you for trusting Toko Kopi Sembilan. Enjoy!')); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            </div>
        </div>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <section class="grid grid-cols-12 gap-gutter">

        
        <div class="col-span-12 lg:col-span-5 border-b lg:border-b-0 lg:border-r border-[#E5E7EB] pb-12 lg:pb-0 lg:pr-12">
            <h2 class="label-tiny text-neutral-500 mb-10 font-bold"><?php echo e(__trans('Status Pesanan', 'Order Status Timeline')); ?></h2>

            <?php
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
                        'desc_done'    => $order->created_at->timezone('Asia/Jakarta')->format('d M Y — H:i'),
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
            ?>

            <div class="relative">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $phases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $state = $phaseState($phase['idx']);
                        $isLast = $phase['idx'] === count($phases) - 1;

                        // Tentukan deskripsi
                        $desc = match($state) {
                            'done'   => $phase['desc_done'],
                            'active' => $phase['desc_active'],
                            default  => $phase['desc_pending'],
                        };
                    ?>

                    <div class="flex items-start">
                        
                        <div class="flex flex-col items-center mr-5" style="width:10px;">
                            <div class="phase-dot <?php echo e($state); ?>"></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isLast): ?>
                                <div class="phase-connector <?php echo e($state); ?>" style="height:80px; margin-top:4px;"></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="pb-8 flex-grow <?php echo e($isLast ? 'pb-0' : ''); ?>">
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($state === 'active'): ?>
                                <span class="current-badge inline-flex items-center gap-1 bg-brand-cream text-brand-accent border border-brand-accent/20 px-2 py-0.5 mb-2 label-tiny text-[9px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-accent inline-block animate-pulse"></span>
                                    <?php echo e(__trans('FASE SAAT INI', 'CURRENT PHASE')); ?>

                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="flex items-center gap-2 mb-1">
                                <span class="material-symbols-outlined text-[14px] <?php echo e($state === 'done' ? 'text-brand-accent' : ($state === 'active' ? 'text-brand-accent' : 'text-neutral-300')); ?>">
                                    <?php echo e($state === 'done' ? 'check_circle' : $phase['icon']); ?>

                                </span>
                                <p class="label-tiny font-bold <?php echo e($state === 'done' ? 'text-neutral-600' : ($state === 'active' ? 'text-[#121212]' : 'text-neutral-300')); ?>">
                                    <?php echo e($phase['num']); ?>. <?php echo e($phase['label']); ?>

                                </p>
                            </div>
                            <p class="font-sans text-xs leading-relaxed ml-5 <?php echo e($state === 'active' ? 'text-neutral-700' : ($state === 'done' ? 'text-neutral-500' : 'text-neutral-400')); ?>">
                                <?php echo e($desc); ?>

                            </p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="mt-8 pt-8 border-t border-[#E5E7EB]">
                <div class="flex justify-between label-tiny text-[9px] text-neutral-400 mb-2">
                    <span><?php echo e(__trans('Progress', 'Progress')); ?></span>
                    <span><?php echo e(round(($currentIdx / 4) * 100)); ?>%</span>
                </div>
                <div class="w-full bg-neutral-100 h-0.5">
                    <div class="h-0.5 bg-[#121212] transition-all duration-700"
                         style="width: <?php echo e(round(($currentIdx / 4) * 100)); ?>%"></div>
                </div>
                <p class="label-tiny text-[9px] text-neutral-400 mt-2">
                    <?php echo e(__trans('Fase ' . ($currentIdx + 1) . ' dari 5', 'Phase ' . ($currentIdx + 1) . ' of 5')); ?>

                </p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isPickupOrder && $order->tracking_events): ?>
                <div class="mt-10 pt-8 border-t border-[#E5E7EB]">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <h2 class="label-tiny text-neutral-500 font-bold"><?php echo e(__trans('Tracking Resi Real-Time', 'Real-Time Tracking')); ?></h2>
                        <span class="text-[9px] text-neutral-400 uppercase tracking-widest">
                            Sync: <?php echo e(optional($order->tracking_synced_at)->timezone('Asia/Jakarta')->format('d M H:i')); ?> WIB
                        </span>
                    </div>
                    <div class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_reverse($order->tracking_events); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-[#E5E7EB] bg-brand-cream p-4">
                                <p class="label-tiny text-[9px] text-neutral-400 mb-1">
                                    <?php echo e(!empty($event['datetime']) ? \Illuminate\Support\Carbon::parse($event['datetime'])->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB' : 'Update Kurir'); ?>

                                </p>
                                <p class="font-sans text-sm font-semibold text-[#121212]"><?php echo e($event['status'] ?? 'Update pengiriman'); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($event['note'])): ?>
                                    <p class="font-sans text-xs text-neutral-500 mt-1"><?php echo e($event['note']); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="col-span-12 lg:col-span-7 lg:pl-12 space-y-10">

            
            <div class="space-y-6">
                <h2 class="label-tiny text-neutral-500 font-bold border-b border-[#E5E7EB] pb-3"><?php echo e(__trans('Produk Dipesan', 'Purchased Products')); ?></h2>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('review_success')): ?>
                    <div class="mb-4 bg-green-50 border border-green-200 text-green-800 p-4 text-xs font-bold uppercase tracking-wider">
                        <?php echo e(session('review_success')); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('review_error')): ?>
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 p-4 text-xs font-bold uppercase tracking-wider">
                        <?php echo e(session('review_error')); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border-b border-[#E5E7EB] pb-6 last:border-b-0 last:pb-0">
                    <div class="flex gap-4 items-center">
                        <div class="w-16 h-20 bg-white border border-[#E5E7EB] overflow-hidden flex-shrink-0 flex items-center justify-center p-0.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->product): ?>
                                <img class="w-full h-full object-contain"
                                     src="<?php echo e($item->product->image_url); ?>"
                                     alt="<?php echo e($item->product_name); ?>">
                            <?php else: ?>
                                <img class="w-full h-full object-contain"
                                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuDb1xpGK5YLtJgXI-Ej1XU8ac6A9zyZ3XMT2g1GnouDhIOXyC-Fh84tjYy6_XxxAxnRgIQNWAC7YknFDTODxK-LmO33YfLZkTikQ2NqiTIx13hRNaJ_l5JBC_6eXsTpsGE5SaZhf-jW8qhKaqWnrC6r0exbZgrfWGpxCAKsHrS3IGSDSs8d2qdXT1iynwNKSuA0ZasXNXXWld-R4vJZkRF5jPsQlHUonMDp1PeAJAQdY4q6g0xNazyE_dgGTy_s46dg1Fdd0H1og7w"
                                     alt="<?php echo e($item->product_name); ?>">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="flex-grow flex flex-col justify-between">
                            <div>
                                <h4 class="font-display text-sm uppercase italic leading-tight text-[#121212]"><?php echo e($item->product_name); ?></h4>
                                <p class="label-tiny text-[9px] text-neutral-400 mt-1"><?php echo e($item->grind_size); ?> | QTY: <?php echo e($item->quantity); ?></p>
                            </div>
                            <span class="font-sans text-xs font-semibold mt-2 text-neutral-800">
                                Rp. <?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?>

                            </span>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusStr === 'Delivered' && $item->product): ?>
                        <?php
                            $existingReview = \App\Models\Review::where('order_id', $order->id)
                                ->where('product_id', $item->product_id)
                                ->first();
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingReview): ?>
                            <div class="mt-4 md:ml-20 bg-neutral-50 p-4 border border-[#E5E7EB] text-xs">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="label-tiny text-[9px] text-emerald-600 font-bold flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                        <?php echo e(__trans('Ulasan Terkirim', 'Review Submitted')); ?>

                                    </span>
                                    <div class="flex gap-0.5 text-brand-accent">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                                            <span class="material-symbols-outlined text-[14px] <?php echo e($i <= $existingReview->rating ? 'fill-current' : 'text-neutral-300'); ?>" style="font-variation-settings: 'FILL' <?php echo e($i <= $existingReview->rating ? 1 : 0); ?>, 'wght' 200">star</span>
                                        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingReview->comment): ?>
                                    <p class="font-sans text-neutral-600 italic">"<?php echo e($existingReview->comment); ?>"</p>
                                <?php else: ?>
                                    <p class="font-sans text-neutral-400 italic"><?php echo e(__trans('Tanpa komentar.', 'No comment.')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="mt-4 md:ml-20 bg-brand-cream p-4 border border-[#E5E7EB]">
                                <span class="label-tiny text-[9px] text-brand-accent font-bold block mb-2"><?php echo e(__trans('Tulis Ulasan untuk', 'Write Review for')); ?> <?php echo e($item->product_name); ?></span>
                                <form action="<?php echo e(route('product.review.store', $item->product_id)); ?>" method="POST" class="space-y-3">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="customer_name" value="<?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?>">
                                    <input type="hidden" name="order_id" value="<?php echo e($order->id); ?>">
                                    
                                    <div class="flex items-center gap-3">
                                        <label class="label-tiny text-[8px] text-neutral-400 font-bold">Rating:</label>
                                        <div class="flex gap-1.5 rating-stars" data-item-id="<?php echo e($item->id); ?>">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                                                <button type="button" class="star-btn text-neutral-300 hover:text-brand-accent transition-colors" data-value="<?php echo e($i); ?>" onclick="setRating(<?php echo e($item->id); ?>, <?php echo e($i); ?>)">
                                                    <span class="material-symbols-outlined text-[16px]">star</span>
                                                </button>
                                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        <input type="hidden" name="rating" id="rating-input-<?php echo e($item->id); ?>" value="5">
                                    </div>

                                    <div class="flex gap-2">
                                        <input type="text" name="comment" class="flex-grow py-2 px-3 outline-none text-xs bg-white border border-[#E5E7EB] text-[#121212] focus:border-brand-accent" placeholder="<?php echo e(__trans('Tulis pendapat Anda tentang kopi ini...', 'Write your review about this coffee...')); ?>">
                                        <button type="submit" class="bg-brand-dark text-white px-4 py-2 text-[10px] font-bold uppercase tracking-wider hover:bg-brand-accent hover:border-brand-accent hover:text-white border border-brand-dark transition-all">
                                            Kirim
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="border-t border-[#E5E7EB] pt-8">
                <div class="grid grid-cols-3 gap-4 font-sans text-sm mb-8">
                    <div>
                        <span class="label-tiny text-neutral-400 block mb-2 font-bold"><?php echo e(__trans('Subtotal', 'Subtotal')); ?></span>
                        <span class="font-semibold text-neutral-800">Rp. <?php echo e(number_format($order->subtotal, 0, ',', '.')); ?></span>
                    </div>
                    <div>
                        <span class="label-tiny text-neutral-400 block mb-2 font-bold"><?php echo e(__trans('Ongkir', 'Shipping')); ?></span>
                        <span class="font-semibold text-neutral-800">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shipping_cost == 0): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPickupOrder): ?>
                                    <?php echo e(__trans('GRATIS (Ambil di Toko)', 'FREE (Store Pickup)')); ?>

                                <?php else: ?>
                                    <span class="text-emerald-700 font-bold"><?php echo e(__trans('GRATIS (Promo Bebas Ongkir)', 'FREE (Free Shipping Promo)')); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php else: ?>
                                Rp. <?php echo e(number_format($order->shipping_cost, 0, ',', '.')); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                    </div>
                    <div>
                        <span class="label-tiny text-neutral-400 block mb-2 font-bold"><?php echo e(__trans('Total Dibayar', 'Total Paid')); ?></span>
                        <span class="font-display text-base font-bold text-[#121212]">
                            Rp. <?php echo e(number_format($order->total_paid, 0, ',', '.')); ?>

                        </span>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-t border-[#E5E7EB] pt-8 text-sm">
                    <div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPickupOrder): ?>
                            <span class="label-tiny text-neutral-400 block mb-3 font-bold"><?php echo e(__trans('Informasi Pengambilan', 'Pickup Information')); ?></span>
                            <address class="not-italic text-neutral-600 leading-relaxed font-sans text-sm">
                                <strong class="text-[#121212]"><?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></strong><br>
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 border border-[#121212] bg-[#121212] text-white label-tiny text-[9px] font-bold mb-2">
                                    <?php echo e(__trans('Ambil di Toko (Local Pickup)', 'Store Pickup (Local Pickup)')); ?>

                                </span><br>
                                <?php echo e(__trans('Silakan ambil pesanan Anda langsung di:', 'Please pick up your order directly at:')); ?><br>
                                <strong>Roastery Toko Kopi Sembilan</strong><br>
                                Tuban, Jawa Timur
                            </address>
                        <?php else: ?>
                            <span class="label-tiny text-neutral-400 block mb-3 font-bold"><?php echo e(__trans('Alamat Pengiriman', 'Delivery Address')); ?></span>
                            <address class="not-italic text-neutral-600 leading-relaxed font-sans text-sm">
                                <strong class="text-[#121212]"><?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></strong><br>
                                <?php echo e($order->shipping_address); ?><br>
                                <?php echo e($order->city); ?><?php echo e($order->postal_code ? ', ' . $order->postal_code : ''); ?>

                            </address>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php
                            $displayedNotes = $order->order_notes;
                            $displayedNotes = preg_replace('/^\[Kurir:[^\]]+\]\r?\n?/', '', $displayedNotes);
                            $displayedNotes = trim($displayedNotes);
                        ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($displayedNotes): ?>
                        <div class="mt-4 p-4 bg-brand-cream border border-[#E5E7EB]">
                            <span class="label-tiny text-neutral-400 block mb-1 text-[9px] font-bold"><?php echo e(__trans('Catatan', 'Notes')); ?></span>
                            <p class="font-sans text-neutral-500 text-xs italic"><?php echo e($displayedNotes); ?></p>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="space-y-5">
                        <div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPickupOrder): ?>
                                <span class="label-tiny text-neutral-400 block mb-2 font-bold"><?php echo e(__trans('Metode Penerimaan', 'Pickup Method')); ?></span>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-neutral-400">store</span>
                                    <p class="text-neutral-600 font-sans text-sm font-semibold"><?php echo e(__trans('Ambil di Toko (Local Pickup)', 'Store Pickup (Local Pickup)')); ?></p>
                                </div>
                            <?php else: ?>
                                <span class="label-tiny text-neutral-400 block mb-2 font-bold"><?php echo e(__trans('Metode Pengiriman', 'Shipping Method')); ?></span>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-neutral-400">local_shipping</span>
                                    <p class="text-neutral-600 font-sans text-sm font-semibold">
                                        <?php
                                            $courierCode = $order->courier;
                                            if (!$courierCode && preg_match('/\[Kurir:\s*([^\]\-]+)/', $order->order_notes, $matches)) {
                                                $courierCode = trim($matches[1]);
                                            }
                                            
                                            $serviceName = $order->shipping_service;
                                            if (!$serviceName && preg_match('/\[Kurir:\s*[^\]\-]+\-\s*([^\]]+)/', $order->order_notes, $matches)) {
                                                $serviceName = trim($matches[1]);
                                            }

                                            $courierDisplay = __trans('Kurir Pengiriman', 'Shipping Courier');
                                            if ($courierCode) {
                                                $cClean = strtolower($courierCode);
                                                if ($cClean === 'jne') {
                                                    $courierDisplay = 'JNE Reguler';
                                                } elseif ($cClean === 'jnt' || $cClean === 'j&t') {
                                                    $courierDisplay = 'J&T';
                                                } else {
                                                    $courierDisplay = strtoupper($courierCode);
                                                }
                                            }
                                            if ($serviceName) {
                                                $courierDisplay .= ' (' . strtoupper($serviceName) . ')';
                                            }
                                        ?>
                                        <?php echo e($courierDisplay); ?>

                                    </p>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->tracking_number): ?>
                        <div>
                            <span class="label-tiny text-neutral-400 block mb-2 font-bold"><?php echo e(__trans('Nomor Resi / Tracking Number', 'Tracking Number')); ?></span>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-neutral-400">local_shipping</span>
                                <p class="text-neutral-600 font-sans text-sm font-semibold tracking-wider"><?php echo e($order->tracking_number); ?></p>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div>
                            <span class="label-tiny text-neutral-400 block mb-2 font-bold"><?php echo e(__trans('Metode Pembayaran', 'Payment Method')); ?></span>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-neutral-400">
                                    <?php echo e($order->payment_method === 'QRIS' ? 'qr_code_2' : 'account_balance'); ?>

                                </span>
                                <p class="text-neutral-600 font-sans text-sm"><?php echo e($order->payment_method); ?></p>
                            </div>
                        </div>
                        <div>
                            <span class="label-tiny text-neutral-400 block mb-2 font-bold"><?php echo e(__trans('Status Pembayaran', 'Payment Status')); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusStr === 'Awaiting Payment'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 border border-brand-accent/20 bg-brand-cream text-brand-accent label-tiny text-[9px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-accent animate-pulse"></span>
                                    <?php echo e(__trans('Belum Dibayar', 'Unpaid')); ?>

                                </span>
                            <?php elseif($statusStr === 'Awaiting Verification'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 border border-amber-300 bg-amber-50 text-amber-700 label-tiny text-[9px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    <?php echo e(__trans('Menunggu Verifikasi', 'Awaiting Verification')); ?>

                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 border border-[#A7F3D0] bg-[#E2F9EB] text-[#121212] label-tiny text-[9px] font-bold">
                                    <span class="material-symbols-outlined text-[12px] text-green-700">check</span>
                                    <?php echo e(__trans('Lunas', 'Paid')); ?>

                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusStr === 'Awaiting Payment'): ?>
            <div class="border-t border-[#E5E7EB] pt-8">
                <a href="<?php echo e(route('order.payment', $order->uuid)); ?>"
                   class="group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[20px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">payments</span>
                    <span><?php echo e(__trans('Selesaikan Pembayaran', 'Complete Payment')); ?></span>
                </a>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="border-t border-[#E5E7EB] pt-8 flex justify-center">
                <a href="<?php echo e(route('order.invoice.download', $order->uuid)); ?>?view=1" target="_blank"
                   class="group w-full sm:w-auto flex items-center justify-center gap-2.5 bg-[#121212] text-white px-8 py-3.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-brand-accent hover:scale-[1.01] active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">print</span>
                    <span><?php echo e(__trans('Cetak / Pratinjau Invoice', 'Print / Preview Invoice')); ?></span>
                </a>
            </div>
        </div>

    </section>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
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
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Project E-Commerce Toko Kopi 9\resources\views/shipping.blade.php ENDPATH**/ ?>