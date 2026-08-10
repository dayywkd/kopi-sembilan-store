<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice <?php echo e($order->transaction_id); ?> - Toko Kopi Sembilan</title>
    <style>
        @media print {
            .no-print, .no-print * {
                display: none !important;
                visibility: hidden !important;
                height: 0 !important;
                width: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            html, body {
                background: #ffffff !important;
                color: #000000 !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
            @page {
                size: A4 portrait;
                margin: 10mm 15mm;
            }
            @media print {
                @page {
                    margin: 0;
                }
                body {
                    margin: 12mm 15mm;
                }
            }
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #121212;
            background-color: #ffffff;
            font-size: 10.5pt;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        
        /* Header Section */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20pt;
            border-bottom: 1.5pt solid #121212;
            padding-bottom: 10pt;
        }
        .header-table td {
            vertical-align: top;
        }
        .logo-img {
            max-height: 48pt;
            width: auto;
        }
        .brand-subtitle {
            font-size: 7.5pt;
            text-transform: uppercase;
            letter-spacing: 1.8pt;
            color: #666666;
            margin-top: 4pt;
        }
        .invoice-title {
            font-size: 22pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2pt;
            text-align: right;
            margin: 0;
            color: #121212;
            line-height: 1;
        }
        .invoice-number {
            font-size: 10.5pt;
            font-weight: 700;
            font-family: 'Courier', monospace;
            text-align: right;
            color: #121212;
            margin-top: 3pt;
        }
        .invoice-date {
            font-size: 8.5pt;
            text-align: right;
            color: #666666;
            margin-top: 2pt;
        }

        /* Status Badge - Neat & Compact */
        .status-badge-container {
            text-align: right;
            margin-top: 6pt;
            margin-bottom: 2pt;
        }
        .status-badge {
            display: inline-block;
            padding: 2.5pt 7pt;
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1pt;
            border: 1pt solid #121212;
            background-color: #ffffff;
            line-height: 1;
        }

        /* Two-Column Info Cards */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20pt;
        }
        .info-table td {
            width: 50%;
            vertical-align: top;
        }
        .info-box {
            padding: 10pt 12pt;
            border: 1pt solid #e5e7eb;
            background-color: #fafafa;
        }
        .info-label {
            font-size: 7.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2pt;
            color: #666666;
            margin-bottom: 5pt;
            border-bottom: 1pt solid #e5e7eb;
            padding-bottom: 3pt;
        }
        .info-name {
            font-size: 10.5pt;
            font-weight: 700;
            color: #121212;
        }
        .info-detail {
            font-size: 9pt;
            color: #444444;
            margin-top: 2.5pt;
        }
        .address-divider {
            margin-top: 5pt;
            border-top: 1pt solid #e5e7eb;
            padding-top: 4pt;
        }

        /* Itemized Order Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18pt;
        }
        .items-table th {
            background-color: #121212;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2pt;
            padding: 7pt 10pt;
            text-align: left;
        }
        .items-table th.text-right {
            text-align: right;
        }
        .items-table th.text-center {
            text-align: center;
        }
        .items-table td {
            padding: 9pt 10pt;
            font-size: 9pt;
            border-bottom: 1pt solid #e5e7eb;
            vertical-align: middle;
        }
        .items-table td.text-right {
            text-align: right;
        }
        .items-table td.text-center {
            text-align: center;
        }
        .product-title {
            font-weight: 700;
            color: #121212;
            font-size: 9.5pt;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
        }
        .product-meta {
            font-size: 8pt;
            color: #666666;
            margin-top: 1.5pt;
        }

        /* Totals Section - Refined & Balanced */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10pt;
        }
        .summary-table td {
            vertical-align: top;
        }
        .notes-cell {
            width: 55%;
            padding-right: 20pt;
            font-size: 8.5pt;
            color: #666666;
        }
        .totals-cell {
            width: 45%;
        }
        .totals-box {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-box td {
            padding: 4pt 0;
            font-size: 9pt;
        }
        .totals-box .label {
            color: #555555;
            text-align: left;
        }
        .totals-box .value {
            font-weight: 700;
            color: #121212;
            text-align: right;
        }
        .totals-box .grand-total td {
            border-top: 1.5pt solid #121212;
            border-bottom: 1.5pt solid #121212;
            padding: 6pt 0;
            margin-top: 4pt;
        }
        .totals-box .grand-total .label {
            font-size: 9pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1pt;
            color: #121212;
        }
        .totals-box .grand-total .value {
            font-size: 11.5pt;
            font-weight: 700;
            color: #121212;
        }

        /* Footer */
        .footer {
            margin-top: 35pt;
            border-top: 1pt solid #e5e7eb;
            padding-top: 12pt;
            text-align: center;
        }
        .footer-title {
            font-size: 8.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2pt;
            color: #121212;
        }
        .footer-text {
            font-size: 7.5pt;
            color: #888888;
            margin-top: 2pt;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoBase64): ?>
                    <img src="<?php echo e($logoBase64); ?>" alt="Toko Kopi Sembilan" class="logo-img">
                <?php else: ?>
                    <div style="font-size: 16pt; font-weight: 800; text-transform: uppercase; letter-spacing: 2pt;">TOKO KOPI SEMBILAN</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="brand-subtitle">Specialty Coffee Roastery · SCA Standards</div>
            </td>
            <td style="text-align: right;">
                <h1 class="invoice-title">INVOICE</h1>
                <div class="invoice-number">#<?php echo e($order->transaction_id); ?></div>
                <div class="invoice-date">Tanggal: <?php echo e($order->created_at ? $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : now()->timezone('Asia/Jakarta')->format('d M Y, H:i')); ?> WIB</div>
                
                <?php
                    $statusVal = (string) ($order->status ?? 'Awaiting Payment');
                    $badgeText = match($statusVal) {
                        'Awaiting Payment'      => 'BELUM DIBAYAR',
                        'Awaiting Verification' => 'MENUNGGU VERIFIKASI',
                        'Paid'                  => 'DIBAYAR',
                        'Packing'               => 'DIKEMAS',
                        'Shipped'               => 'DIKIRIM',
                        'Delivered'             => 'SELESAI',
                        default                 => strtoupper($statusVal),
                    };
                ?>
                <div class="status-badge-container">
                    <span class="status-badge"><?php echo e($badgeText); ?></span>
                </div>
            </td>
        </tr>
    </table>

    <!-- Billing & Shipping Details -->
    <table class="info-table">
        <tr>
            <td style="padding-right: 8pt;">
                <div class="info-box">
                    <div class="info-label">Penerbit / Roastery</div>
                    <div class="info-name">TOKO KOPI SEMBILAN</div>
                    <div class="info-detail">Kutorejo, Kec. Tuban, Kabupaten Tuban</div>
                    <div class="info-detail">Jawa Timur 62311, Indonesia</div>
                    <div class="info-detail">WA: +62 853-3668-8839</div>
                </div>
            </td>
            <td style="padding-left: 8pt;">
                <div class="info-box">
                    <div class="info-label">Ditagihkan Kepada</div>
                    <div class="info-name"><?php echo e(trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? '')) ?: 'Pelanggan'); ?></div>
                    <div class="info-detail">Email: <?php echo e($order->email ?? '-'); ?></div>
                    <?php
                        $courierName = strtoupper($order->courier ?? '');
                        $serviceName = strtoupper($order->shipping_service ?? '');
                        if ($courierName === 'PICKUP' || str_contains(strtolower($order->shipping_address ?? ''), 'ambil di toko')) {
                            $formattedCourier = 'Ambil di Toko (Local Pickup)';
                        } else {
                            $formattedCourier = $courierName . ($serviceName && $serviceName !== $courierName ? ' (' . $serviceName . ')' : '');
                        }

                        $rawAddr = trim($order->shipping_address ?? '-');
                        $cityVal = trim($order->city ?? '');
                        $postalVal = trim($order->postal_code ?? '');
                        
                        $displayAddr = $rawAddr;
                        if ($cityVal && !str_contains(strtolower($rawAddr), strtolower($cityVal))) {
                            $displayAddr .= ', ' . $cityVal;
                        }
                        if ($postalVal && !str_contains($rawAddr, $postalVal)) {
                            $displayAddr .= ' ' . $postalVal;
                        }
                    ?>
                    <div class="info-detail">Metode Pembayaran: <strong><?php echo e($order->payment_method ?? '-'); ?></strong></div>
                    <div class="info-detail">Kurir / Pengiriman: <strong><?php echo e($formattedCourier); ?></strong></div>
                    <div class="info-detail address-divider">
                        <strong>Alamat Tujuan:</strong><br>
                        <?php echo e($displayAddr); ?>

                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 45%;">Produk &amp; Varian</th>
                <th class="text-center" style="width: 12%;">Qty</th>
                <th class="text-right" style="width: 18%;">Harga Satuan</th>
                <th class="text-right" style="width: 20%;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td style="color: #888888;"><?php echo e($index + 1); ?></td>
                <td>
                    <div class="product-title"><?php echo e($item->product_name ?? 'Produk'); ?></div>
                    <div class="product-meta">Varian Ukuran: <?php echo e($item->grind_size ?? '-'); ?></div>
                </td>
                <td class="text-center" style="font-weight: 700;"><?php echo e($item->quantity ?? 1); ?></td>
                <td class="text-right">Rp <?php echo e(number_format((float)($item->price ?? 0), 0, ',', '.')); ?></td>
                <td class="text-right" style="font-weight: 700;">Rp <?php echo e(number_format((float)(($item->price ?? 0) * ($item->quantity ?? 1)), 0, ',', '.')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <!-- Totals & Payment Summary -->
    <table class="summary-table">
        <tr>
            <td class="notes-cell">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty(trim($order->order_notes ?? ''))): ?>
                    <div style="font-weight: 700; text-transform: uppercase; font-size: 7.5pt; letter-spacing: 1pt; color: #121212; margin-bottom: 3pt;">Catatan Pesanan</div>
                    <p style="margin: 0; line-height: 1.4; color: #333333; font-style: italic;">
                        "<?php echo e($order->order_notes); ?>"
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td class="totals-cell">
                <table class="totals-box">
                    <tr>
                        <td class="label">Subtotal Produk</td>
                        <td class="value">Rp <?php echo e(number_format((float)($order->subtotal ?? 0), 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Ongkos Kirim</td>
                        <td class="value">
                            <?php echo e((float)($order->shipping_cost ?? 0) == 0 ? 'GRATIS' : 'Rp ' . number_format((float)($order->shipping_cost ?? 0), 0, ',', '.')); ?>

                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((float)($order->discount_amount ?? 0) > 0): ?>
                    <tr>
                        <td class="label" style="color: #25d366;">Diskon Promo</td>
                        <td class="value" style="color: #25d366;">-Rp <?php echo e(number_format((float)($order->discount_amount ?? 0), 0, ',', '.')); ?></td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr class="grand-total">
                        <td class="label">Total Bayar</td>
                        <td class="value">Rp <?php echo e(number_format((float)($order->total_paid ?? 0), 0, ',', '.')); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-title">TOKO KOPI SEMBILAN — SPECIALTY COFFEE ROASTERY</div>
        <div class="footer-text">Kutorejo, Tuban, Jawa Timur · Website Resmi: www.tokokopisembilan.com · WA: +62 813-2869-806</div>
        <div class="footer-text" style="margin-top: 3pt; font-size: 7pt; color: #aaaaaa;">Dokumen ini diterbitkan secara elektronik oleh Toko Kopi Sembilan dan sah tanpa tanda tangan basah.</div>
    </div>

    <!-- Script Auto Print -->
    <script>
        function doPrint() {
            if (!window.hasPrinted) {
                window.hasPrinted = true;
                window.print();
            }
        }
        if (document.readyState === 'complete') {
            setTimeout(doPrint, 200);
        } else {
            window.addEventListener('load', function() {
                setTimeout(doPrint, 200);
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\ASUS\Project E-Commerce Toko Kopi 9\resources\views/pdf/invoice.blade.php ENDPATH**/ ?>