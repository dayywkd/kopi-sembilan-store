<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BiteshipService
{
    /**
     * Membuat pesanan pengiriman ke API Biteship Production.
     * Mengembalikan array ['success' => bool, 'message' => string, 'waybill_id' => string|null].
     */
    public static function createOrder(Order $order): array
    {
        // 1. Pesanan 'Ambil di Toko' tidak butuh kurir
        if ($order->courier === 'pickup' || str_contains(strtolower($order->shipping_address ?? ''), 'ambil di toko')) {
            return [
                'success' => true,
                'message' => 'Pesanan diambil di toko (Local Pickup), tidak memerlukan order kurir Biteship.',
                'waybill_id' => null,
            ];
        }

        // 2. API Key wajib ada
        $apiKey = config('services.biteship.api_key');
        if (!$apiKey) {
            return [
                'success' => false,
                'message' => 'API Key Biteship belum dikonfigurasi di file .env (BITESHIP_API_KEY).',
                'waybill_id' => null
            ];
        }

        $originPostalCode = (int) config('services.biteship.origin_postal_code', 62311);
        $baseUrl = rtrim(config('services.biteship.base_url', 'https://api.biteship.com/v1'), '/');

        // 3. Build items dari order
        $items = [];
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            $name = $product ? $product->name : ($item->product_name ?? 'Kopi');
            $selectedSize = $item->grind_size ?? '100gr';

            $weight = 200;
            if (preg_match('/(\d+)\s*(gr|g|gram|kg)/i', $selectedSize, $m)) {
                $num = (int) $m[1];
                $weight = strtolower($m[2]) === 'kg' ? $num * 1000 : $num;
            }
            $weight = max(50, $weight);

            $items[] = [
                'name'        => $name . ' (' . $selectedSize . ')',
                'description' => 'Specialty Coffee',
                'value'       => (float) $item->price,
                'quantity'    => (int) $item->quantity,
                'weight'      => $weight,
            ];
        }

        if (empty($items)) {
            $items[] = [
                'name'        => 'Produk Kopi Sembilan',
                'description' => 'Specialty Coffee',
                'value'       => (float) $order->subtotal,
                'quantity'    => 1,
                'weight'      => 500,
            ];
        }

        // 4. Postal code tujuan
        $destPostalCode = preg_replace('/[^0-9]/', '', (string) $order->postal_code);
        if (empty($destPostalCode)) {
            $destPostalCode = '62311';
        }

        // 5. Panggil Rates API dengan postal_code saja (tanpa area_id agar tidak crash 400)
        $validCourier = null;
        $validType    = null;

        $savedCourier = strtolower(trim($order->courier ?: 'jne'));
        if (in_array($savedCourier, ['', 'courier', 'pickup'])) {
            $savedCourier = 'jne';
        }

        // Daftar kurir yang akan ditanyakan ongkirnya
        $allCouriers = implode(',', array_unique(array_filter([
            $savedCourier, 'jne', 'jnt', 'sicepat', 'anteraja', 'ninja', 'tiki', 'lion', 'pos', 'idexpress'
        ])));

        try {
            $ratesBody = [
                'origin_postal_code'      => $originPostalCode,
                'destination_postal_code' => (int) $destPostalCode,
                'couriers'                => $allCouriers,
                'items'                   => $items,
            ];

            $ratesRes = Http::timeout(20)->withHeaders([
                'authorization' => $apiKey,
                'content-type'  => 'application/json',
            ])->post("{$baseUrl}/rates/couriers", $ratesBody);

            $pricings = $ratesRes->json()['pricing'] ?? [];

            // Normalisasi service name → kode resmi Biteship
            $savedService    = strtolower(trim($order->shipping_service ?: ''));
            $serviceMap      = [
                'reguler' => 'reg', 'regular' => 'reg', 'ekonomi' => 'oke',
                'economy' => 'oke', 'express'  => 'yes', 'ekspres' => 'yes',
                'yes'     => 'yes', 'oke'      => 'oke', 'reg'     => 'reg',
                'ez'      => 'ez',  'ctc'      => 'ctc', 'best'    => 'best',
                'sds'     => 'sds', 'halu'     => 'halu',
            ];
            $normalizedSaved = $serviceMap[$savedService] ?? $savedService;

            if (!empty($pricings)) {
                // Match persis: kurir + tipe
                foreach ($pricings as $p) {
                    if (strtolower($p['courier_code'] ?? '') === $savedCourier
                        && strtolower($p['courier_service_code'] ?? '') === $normalizedSaved) {
                        $validCourier = strtolower($p['courier_code']);
                        $validType    = strtolower($p['courier_service_code']);
                        break;
                    }
                }
                // Fallback: kurir sama, tipe apa pun
                if (!$validCourier) {
                    foreach ($pricings as $p) {
                        if (strtolower($p['courier_code'] ?? '') === $savedCourier) {
                            $validCourier = strtolower($p['courier_code']);
                            $validType    = strtolower($p['courier_service_code'] ?? 'reg');
                            break;
                        }
                    }
                }
                // Fallback: kurir pertama yang tersedia
                if (!$validCourier) {
                    $validCourier = strtolower($pricings[0]['courier_code'] ?? 'jne');
                    $validType    = strtolower($pricings[0]['courier_service_code'] ?? 'reg');
                }

                Log::info("Biteship Rates OK for #{$order->transaction_id}: {$validCourier}/{$validType}");
            } else {
                Log::warning("Biteship Rates kosong untuk #{$order->transaction_id}: " . $ratesRes->body());
            }
        } catch (\Exception $e) {
            Log::warning("Biteship Rates exception untuk #{$order->transaction_id}: " . $e->getMessage());
        }

        // Fallback jika Rates API gagal
        if (!$validCourier) {
            $validCourier = $savedCourier ?: 'jne';
            $validType    = 'reg';
        }

        // 6. Format nomor telepon penerima
        $destinationPhone = preg_replace('/[^0-9]/', '', $order->phone ?: '081234567890');
        if (!str_starts_with($destinationPhone, '0') && !str_starts_with($destinationPhone, '62')) {
            $destinationPhone = '0' . $destinationPhone;
        }

        // 7. Buat Order ke Biteship
        $orderBody = [
            'origin_contact_name'  => config('services.biteship.origin_name', 'Toko Kopi Sembilan'),
            'origin_contact_phone' => config('services.biteship.origin_phone', '085336688839'),
            'origin_address'       => config('services.biteship.origin_address', 'Kutorejo, Kec. Tuban, Kabupaten Tuban, Jawa Timur 62311'),
            'origin_note'          => 'Specialty Coffee Roastery',
            'origin_postal_code'   => $originPostalCode,

            'destination_contact_name'  => trim($order->first_name . ' ' . $order->last_name) ?: 'Pelanggan Toko Kopi 9',
            'destination_contact_phone' => $destinationPhone,
            'destination_contact_email' => $order->email ?: 'customer@tokokopisembilan.com',
            'destination_address'       => $order->shipping_address ?: 'Alamat Pembeli',
            'destination_postal_code'   => (int) $destPostalCode,
            'destination_note'          => $order->order_notes ?: '',

            'courier_company' => $validCourier,
            'courier_type'    => $validType,
            'delivery_type'   => 'now',
            'items'           => $items,
        ];

        Log::info("Membuat Biteship order untuk #{$order->transaction_id}", [
            'courier'   => $validCourier,
            'type'      => $validType,
            'dest_code' => $destPostalCode,
        ]);

        try {
            $response = Http::timeout(30)->withHeaders([
                'authorization' => $apiKey,
                'content-type'  => 'application/json',
            ])->post("{$baseUrl}/orders", $orderBody);

            if ($response->successful()) {
                $data            = $response->json();
                $biteshipOrderId = $data['id'] ?? null;
                $waybillId       = $data['courier']['waybill_id']
                    ?? $data['courier']['tracking_id']
                    ?? $data['waybill_id']
                    ?? null;

                $order->biteship_order_id = $biteshipOrderId;
                $order->courier           = $validCourier;
                $order->shipping_service  = $validType;
                $order->status            = 'Shipped';
                if ($waybillId) {
                    $order->tracking_number = $waybillId;
                }

                $events   = $order->tracking_events ?? [];
                $events[] = [
                    'event'      => 'order.created',
                    'status'     => 'allocated',
                    'waybill_id' => $waybillId,
                    'note'       => 'Pesanan dikirim via ' . strtoupper($validCourier) . ' ' . strtoupper($validType)
                        . '. Resi: ' . ($waybillId ?: 'Menunggu kurir'),
                    'timestamp'  => now()->toIso8601String(),
                ];
                $order->tracking_events    = $events;
                $order->tracking_synced_at = now();
                $order->save();

                Log::info("Biteship order BERHASIL untuk #{$order->transaction_id}", [
                    'biteship_order_id' => $biteshipOrderId,
                    'waybill_id'        => $waybillId,
                ]);

                return [
                    'success'           => true,
                    'message'           => 'Pesanan berhasil dikirim via ' . strtoupper($validCourier) . ' ' . strtoupper($validType) . '!'
                        . ($waybillId ? ' Nomor Resi: ' . $waybillId : ' (Resi akan dikirim oleh kurir)'),
                    'waybill_id'        => $waybillId,
                    'biteship_order_id' => $biteshipOrderId,
                ];
            }

            $errorBody = $response->json();
            $errorMsg  = $errorBody['error'] ?? $errorBody['message'] ?? $response->body();
            Log::error("Biteship order GAGAL untuk #{$order->transaction_id}: " . $response->body());

            // Deteksi jika Bite points / Saldo Biteship kurang
            if (str_contains(strtolower($errorMsg), 'bite points') || str_contains(strtolower($errorMsg), 'tidak cukup')) {
                $errorMsg = 'Saldo / Bite Points pada akun Biteship Anda tidak cukup. Silakan lakukan Top Up saldo di Dashboard Biteship (dashboard.biteship.com).';
            }

            return [
                'success'    => false,
                'message'    => 'Gagal membuat order di Biteship: ' . $errorMsg,
                'waybill_id' => null,
            ];
        } catch (\Exception $e) {
            Log::error("Biteship exception untuk #{$order->transaction_id}: " . $e->getMessage());

            return [
                'success'    => false,
                'message'    => 'Kesalahan sistem saat menghubungi Biteship: ' . $e->getMessage(),
                'waybill_id' => null,
            ];
        }
    }
}
