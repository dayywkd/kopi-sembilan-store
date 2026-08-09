@php
    $rawNotes = $order->order_notes;
    $courierInfo = $order->shipping_service ?: ($order->courier ?: null);
    $cleanNotes = $rawNotes;

    // Jika ada pola [Kurir: XYZ] di notes (untuk pesanan lama)
    if (preg_match('/^\[Kurir:\s*([^\]]+)\]\s*\r?\n?(.*)$/s', $rawNotes, $matches)) {
        if (!$courierInfo) {
            $courierInfo = $matches[1];
        }
        $cleanNotes = trim($matches[2]);
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resi & Invoice #{{ $order->transaction_id }} - Toko Kopi Sembilan</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #ffffff;
            color: #121212;
            margin: 0;
            padding: 24px;
            font-size: 11pt;
            line-height: 1.5;
        }
        .container {
            max-width: 820px;
            margin: 0 auto;
            border: 1.5pt solid #121212;
            padding: 32px;
            background-color: #ffffff;
        }
        .no-print-bar {
            text-align: center;
            margin-bottom: 24px;
        }
        .no-print-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background-color: #121212;
            color: #ffffff;
            border: 1px solid #121212;
            cursor: pointer;
            text-align: center;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            transition: all 0.3s;
        }
        .no-print-btn:hover {
            background-color: #ffffff;
            color: #121212;
        }
        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #666666;
            font-size: 12px;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            color: #121212;
        }

        /* Header Section */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2pt solid #121212;
            padding-bottom: 14px;
            margin-bottom: 24px;
        }
        .header-table td {
            vertical-align: top;
        }
        .brand-title {
            font-size: 20pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2pt;
            margin: 0;
            color: #121212;
        }
        .brand-subtitle {
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 2pt;
            color: #666666;
            margin-top: 4px;
        }
        .invoice-tag {
            font-size: 22pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2pt;
            text-align: right;
            margin: 0;
            color: #121212;
        }
        .invoice-id {
            font-size: 11pt;
            font-weight: 700;
            font-family: monospace;
            text-align: right;
            color: #121212;
            margin-top: 4px;
        }

        /* Info Grid Cards */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }
        .info-card {
            border: 1px solid #E5E7EB;
            padding: 16px;
            background-color: #FAFAFA;
        }
        .info-card-title {
            font-size: 8pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5pt;
            color: #666666;
            border-bottom: 1px solid #E5E7EB;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .info-card-name {
            font-size: 11pt;
            font-weight: 700;
            color: #121212;
        }
        .info-card-detail {
            font-size: 9.5pt;
            color: #444444;
            margin-top: 3px;
        }

        /* Section Title */
        .section-header {
            font-size: 8.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.8pt;
            color: #121212;
            border-bottom: 1.5pt solid #121212;
            padding-bottom: 6px;
            margin-top: 28px;
            margin-bottom: 12px;
        }

        /* Data Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th {
            background-color: #121212;
            color: #ffffff;
            font-size: 8pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5pt;
            padding: 10px 12px;
            text-align: left;
        }
        .items-table td {
            padding: 12px;
            font-size: 9.5pt;
            border-bottom: 1px solid #E5E7EB;
            vertical-align: middle;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Totals Box */
        .totals-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 24px;
        }
        .totals-table {
            width: 320px;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 6px 0;
            font-size: 9.5pt;
        }
        .totals-table .label { color: #555555; }
        .totals-table .value { font-weight: 700; text-align: right; color: #121212; }
        .totals-table .grand-total td {
            border-top: 1.5pt solid #121212;
            border-bottom: 1.5pt solid #121212;
            padding: 10px 0;
            font-size: 11pt;
            font-weight: 800;
        }

        /* Shipping Label Box */
        .shipping-label-wrapper {
            margin-top: 40px;
            border: 2pt solid #121212;
            padding: 24px;
            background-color: #ffffff;
            page-break-before: always;
        }
        .shipping-label-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2pt solid #121212;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .shipping-label-title {
            font-size: 16pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2pt;
            margin: 0;
        }
        .shipping-badge {
            background-color: #121212;
            color: #ffffff;
            font-size: 9pt;
            font-weight: 700;
            letter-spacing: 1pt;
            padding: 4px 10px;
        }

        .shipping-address-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }
        .shipping-box {
            border: 1px solid #121212;
            padding: 16px;
            background-color: #FAFAFA;
        }
        .shipping-box h4 {
            margin: 0 0 8px 0;
            font-size: 8pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5pt;
            border-bottom: 1px solid #121212;
            padding-bottom: 4px;
        }
        .shipping-box p {
            margin: 4px 0;
            font-size: 9.5pt;
        }

        .shipping-bar {
            border: 1.5pt solid #121212;
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9.5pt;
            background-color: #121212;
            color: #ffffff;
        }

        .footer-note {
            text-align: center;
            margin-top: 32px;
            border-top: 1px solid #E5E7EB;
            padding-top: 14px;
            font-size: 8pt;
            color: #888888;
            text-transform: uppercase;
            letter-spacing: 1.2pt;
        }

        @media print {
            body { padding: 0; }
            .container { border: none; padding: 0; width: 100%; max-width: 100%; }
            .no-print { display: none !important; }
            .shipping-label-wrapper { page-break-before: always; }
        }
    </style>
</head>
<body>

<div class="no-print no-print-bar">
    <button onclick="window.print()" class="no-print-btn">
        <span style="font-size: 14px;">🖨️</span> Cetak Resi & Invoice
    </button>
    <br>
    <a href="/admin/orders" class="back-link">&larr; Kembali ke Dashboard Admin</a>
</div>

<div class="container">
    <!-- Header -->
    <table class="header-table">
        <tr>
            <td>
                <h1 class="brand-title">TOKO KOPI SEMBILAN</h1>
                <div class="brand-subtitle">Specialty Coffee Roastery · SCA Standards</div>
                <div style="font-size: 9pt; color: #444; margin-top: 6px;">Kutorejo, Tuban, Jawa Timur · WA: +62 853-3668-8839</div>
            </td>
            <td style="text-align: right;">
                <h2 class="invoice-tag">FAKTUR / RESI</h2>
                <div class="invoice-id">#{{ $order->transaction_id }}</div>
                <div style="font-size: 8.5pt; color: #666; margin-top: 4px;">Tanggal: {{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    <!-- Info Grid -->
    <div class="info-grid">
        <div class="info-card">
            <div class="info-card-title">Penerima / Tujuan</div>
            <div class="info-card-name">{{ trim($order->first_name . ' ' . $order->last_name) }}</div>
            <div class="info-card-detail">{{ $order->shipping_address }}</div>
            <div class="info-card-detail">{{ $order->city }}{{ $order->postal_code ? ', ' . $order->postal_code : '' }}</div>
            <div class="info-card-detail">Email: {{ $order->email }}</div>
            @if($order->phone)<div class="info-card-detail">Telp/WA: {{ $order->phone }}</div>@endif
        </div>
        <div class="info-card">
            <div class="info-card-title">Informasi Pesanan</div>
            <div class="info-card-detail">No. Transaksi: <strong>#{{ $order->transaction_id }}</strong></div>
            <div class="info-card-detail">Metode Pembayaran: <strong>{{ $order->payment_method }}</strong></div>
            <div class="info-card-detail">Layanan Pengiriman: <strong>{{ $courierInfo ?? 'Ambil di Toko (Local Pickup)' }}</strong></div>
            <div class="info-card-detail">Status Pesanan: <strong>{{ strtoupper((string) $order->status) }}</strong></div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="section-header">Rincian Produk</div>
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 50%;">Produk &amp; Ukuran</th>
                <th class="text-right" style="width: 15%;">Harga</th>
                <th class="text-center" style="width: 10%;">Qty</th>
                <th class="text-right" style="width: 20%;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td style="color: #888888;">{{ $index + 1 }}</td>
                    <td>
                        <div style="font-weight: 700; text-transform: uppercase; color: #121212;">{{ $item->product_name }}</div>
                        <div style="font-size: 8pt; color: #666666;">Varian: {{ $item->grind_size }}</div>
                    </td>
                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-center" style="font-weight: 700;">{{ $item->quantity }}</td>
                    <td class="text-right" style="font-weight: 700;">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <div class="totals-wrapper">
        <table class="totals-table">
            <tr>
                <td class="label">Subtotal Produk:</td>
                <td class="value">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Ongkos Kirim:</td>
                <td class="value">{{ $order->shipping_cost == 0 ? 'GRATIS' : 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') }}</td>
            </tr>
            @if($order->discount_amount > 0)
            <tr>
                <td class="label" style="color: #25d366;">Diskon Promo ({{ $order->coupon_code }}):</td>
                <td class="value" style="color: #25d366;">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="grand-total">
                <td class="label">TOTAL BAYAR:</td>
                <td class="value">Rp {{ number_format($order->total_paid, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    @if($cleanNotes)
        <div class="section-header">Catatan Pembeli</div>
        <div style="font-style: italic; background-color: #FAFAFA; border: 1px solid #E5E7EB; padding: 12px; font-size: 9.5pt; color: #444444;">
            "{{ $cleanNotes }}"
        </div>
    @endif

    <!-- SHIPPING LABEL SECTION -->
    <div class="shipping-label-wrapper">
        <div class="shipping-label-header">
            <h2 class="shipping-label-title">LABEL PENGIRIMAN</h2>
            <div class="shipping-badge">TRX: #{{ $order->transaction_id }}</div>
        </div>

        <div class="shipping-address-grid">
            <div class="shipping-box">
                <h4>PENERIMA:</h4>
                <p><strong>{{ trim($order->first_name . ' ' . $order->last_name) }}</strong></p>
                @if (str_contains(strtolower($order->shipping_address), 'ambil di toko') || str_contains(strtolower($order->courier ?? ''), 'pickup'))
                    <p><em>[ AMBIL DI TOKO / LOCAL PICKUP ]</em></p>
                    <p>Lokasi: Roastery Toko Kopi Sembilan (Kutorejo, Tuban)</p>
                @else
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->city }}{{ $order->postal_code ? ' - ' . $order->postal_code : '' }}</p>
                @endif
                @if($order->phone)
                    <p><strong>Telp/WA:</strong> {{ $order->phone }}</p>
                @endif
                @if($order->biteship_area_name)
                    <p style="font-size: 8.5pt; color: #666; margin-top: 4px;">Wilayah: {{ $order->biteship_area_name }}</p>
                @endif
            </div>
            <div class="shipping-box">
                <h4>PENGIRIM:</h4>
                <p><strong>TOKO KOPI SEMBILAN ROASTERY</strong></p>
                <p>Jl. Pemuda Kutorejo Gg. II No.230, Kutorejo, Kec. Tuban, Kabupaten Tuban, Jawa Timur 62311</p>
                <p><strong>WA Roastery:</strong> +62 853-3668-8839</p>
            </div>
        </div>

        <div class="shipping-bar">
            <div><strong>KURIR / EXPEDISI:</strong> {{ strtoupper($courierInfo ?? 'LOCAL PICKUP / KURIR') }}</div>
            <div><strong>NO. RESI:</strong> {{ $order->tracking_number ?: '[ MENUNGGU INPUT RESI ]' }}</div>
        </div>
        
        @if($cleanNotes)
            <div style="margin-top: 12px; font-size: 9pt; border: 1px solid #E5E7EB; background-color: #FAFAFA; padding: 10px;">
                <strong>Instruksi Pengiriman:</strong> {{ $cleanNotes }}
            </div>
        @endif
    </div>

    <div class="footer-note">
        TOKO KOPI SEMBILAN — SPECIALTY COFFEE ROASTERY · TUBAN, JAWA TIMUR
    </div>
</div>

<script>
    // Auto trigger print dialog
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            window.print();
        }, 500);
    });
</script>
</body>
</html>
