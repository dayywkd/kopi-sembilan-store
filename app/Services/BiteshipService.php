<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BiteshipService
{
    /**
     * Membuat pesanan pengiriman resmi ke API Biteship.
     * Mengembalikan array status ['success' => bool, 'message' => string, 'waybill_id' => string|null].
     */
    public static function createOrder(Order $order): array
    {
        // 1. Jika pesanan 'Ambil di Toko', tidak perlu membuat order ke kurir Biteship
        if ($order->courier === 'pickup' || str_contains(strtolower($order->shipping_address ?? ''), 'ambil di toko')) {
            return [
                'success' => true,
                'message' => 'Pesanan diambil di toko (Local Pickup), tidak memerlukan order kurir Biteship.',
                'waybill_id' => null,
            ];
        }

        // 2. Jika Biteship di-mock (Development Testing Mode tanpa API key asli)
        if (config('services.biteship.mock', false)) {
            $mockOrder = 'BITESHIP-MOCK-' . strtoupper(\Illuminate\Support\Str::random(8));
            $mockWaybill = strtoupper($order->courier ?: 'JNE') . rand(1000000000, 9999999999);

            $order->biteship_order_id = $mockOrder;
            $order->tracking_number = $mockWaybill;
            if (in_array($order->status, ['Awaiting Payment', 'Awaiting Verification', 'Paid', 'Packing'])) {
                $order->status = 'Shipped';
            }
            $order->save();

            return [
                'success' => true,
                'message' => 'Order Biteship berhasil dibuat (Mock Mode). Nomor Resi: ' . $mockWaybill,
                'waybill_id' => $mockWaybill,
                'biteship_order_id' => $mockOrder
            ];
        }

        // 3. API Key
        $apiKey = config('services.biteship.api_key');
        if (!$apiKey) {
            return [
                'success' => false,
                'message' => 'API Key Biteship belum dikonfigurasi di file .env (BITESHIP_API_KEY).',
                'waybill_id' => null
            ];
        }

        $originPostalCode = (int) config('services.biteship.origin_postal_code', 62311);
        $baseUrl = config('services.biteship.base_url', 'https://api.biteship.com/v1');

        // 4. Parse items order
        $items = [];
        $totalWeight = 0;
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            $name = $product ? $product->name : ($item->product_name ?? 'Kopi');
            $selectedSize = $item->grind_size ?? '100gr';

            // Estimasi berat dalam gram
            $weight = 200;
            if (preg_match('/(\d+)\s*(gr|g|gram|kg)/i', $selectedSize, $m)) {
                $num = (int)$m[1];
                $unit = strtolower($m[2]);
                $weight = ($unit === 'kg') ? $num * 1000 : $num;
            }
            $weight = max(50, $weight);
            $totalWeight += $weight * (int) $item->quantity;

            $items[] = [
                'name' => $name . ' (' . $selectedSize . ')',
                'description' => 'Specialty Coffee',
                'value' => (float) $item->price,
                'quantity' => (int) $item->quantity,
                'weight' => $weight
            ];
        }

        if (empty($items)) {
            $totalWeight = 500;
            $items[] = [
                'name' => 'Produk Kopi Sembilan',
                'description' => 'Specialty Coffee',
                'value' => (float) $order->subtotal,
                'quantity' => 1,
                'weight' => 500
            ];
        }

        // 5. Pastikan postal code & area ID tersedia
        $destPostalCode = preg_replace('/[^0-9]/', '', (string) $order->postal_code);
        if (empty($destPostalCode)) {
            $destPostalCode = '62311';
        }

        $areaId = $order->biteship_area_id;
        if (empty($areaId)) {
            $queryTerm = $destPostalCode ?: ($order->city ?: 'Tuban');
            try {
                $areaRes = Http::withHeaders(['authorization' => $apiKey])
                    ->get("{$baseUrl}/maps/areas", [
                        'countries' => 'ID',
                        'input' => $queryTerm
                    ]);
                if ($areaRes->successful()) {
                    $areasList = $areaRes->json()['areas'] ?? [];
                    if (!empty($areasList[0]['id'])) {
                        $areaId = $areasList[0]['id'];
                        $order->biteship_area_id = $areaId;
                        $order->save();
                        Log::info("Auto area lookup success for #{$order->transaction_id}: {$areaId}");
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Failed auto-area lookup for #{$order->transaction_id}: " . $e->getMessage());
            }
        }

        // 6. ⭐ KUNCI UTAMA: Panggil Rates API dulu untuk dapatkan courier+type yang VALID untuk rute ini
        //    Dengan cara ini kita tidak perlu menebak-nebak nilai courier_type yang benar
        $validCourier = null;
        $validType = null;

        try {
            // Hanya query jne,jnt untuk menghindari error kurir lain di Sandbox
            $savedCourier = strtolower(trim($order->courier ?: 'jne'));
            if (in_array($savedCourier, ['', 'courier', 'pickup'])) {
                $savedCourier = 'jne';
            }
            // Selalu sertakan kurir yang dipilih + jne sebagai backup
            $courierList = implode(',', array_unique(array_filter([$savedCourier, 'jne', 'jnt'])));

            $ratesBody = [
                'origin_postal_code' => $originPostalCode,
                'destination_postal_code' => (int) $destPostalCode,
                'couriers' => $courierList,
                'items' => $items
            ];
            if ($areaId) {
                $ratesBody['destination_area_id'] = $areaId;
            }

            $ratesRes = Http::timeout(15)->withHeaders([
                'authorization' => $apiKey,
                'content-type' => 'application/json'
            ])->post("{$baseUrl}/rates/couriers", $ratesBody);

            // Biteship kadang mengembalikan 200 atau partial-error, parsing tetap bisa dilakukan
            $ratesJson = $ratesRes->json();
            $pricings = $ratesJson['pricing'] ?? [];

            // Normalisasi: "Reguler" → "reg", "Regular" → "reg", dll.
            $savedService = strtolower(trim($order->shipping_service ?: ''));
            $serviceMap = [
                'reguler' => 'reg', 'regular' => 'reg', 'ekonomi' => 'oke',
                'economy' => 'oke', 'express' => 'yes', 'ekspres' => 'yes',
                'yes' => 'yes', 'oke' => 'oke', 'reg' => 'reg', 'ez' => 'ez',
                'ctc' => 'ctc', 'best' => 'best', 'sds' => 'sds',
            ];
            $normalizedSaved = $serviceMap[$savedService] ?? $savedService;

            if (!empty($pricings)) {
                // Coba match kurir + tipe persis
                foreach ($pricings as $p) {
                    $pCourier = strtolower($p['courier_code'] ?? '');
                    $pType = strtolower($p['courier_service_code'] ?? '');
                    if ($pCourier === $savedCourier && $pType === $normalizedSaved) {
                        $validCourier = $pCourier;
                        $validType = $pType;
                        break;
                    }
                }
                // Fallback: kurir sama, tipe apapun
                if (!$validCourier) {
                    foreach ($pricings as $p) {
                        $pCourier = strtolower($p['courier_code'] ?? '');
                        if ($pCourier === $savedCourier) {
                            $validCourier = $pCourier;
                            $validType = strtolower($p['courier_service_code'] ?? 'reg');
                            break;
                        }
                    }
                }
                // Fallback: kurir pertama yang tersedia
                if (!$validCourier) {
                    $validCourier = strtolower($pricings[0]['courier_code'] ?? 'jne');
                    $validType = strtolower($pricings[0]['courier_service_code'] ?? 'reg');
                }

                Log::info("Rates API resolved for #{$order->transaction_id}: courier={$validCourier}, type={$validType} (from " . count($pricings) . " options)");
            } else {
                Log::warning("Rates API returned no pricing for #{$order->transaction_id}: " . $ratesRes->body());
            }
        } catch (\Exception $e) {
            Log::warning("Rates API exception for #{$order->transaction_id}: " . $e->getMessage());
        }

        // Jika Rates API gagal, gunakan nilai fallback manual
        if (!$validCourier) {
            $validCourier = strtolower(trim($order->courier ?: 'jne'));
            if (in_array($validCourier, ['', 'courier', 'pickup'])) {
                $validCourier = 'jne';
            }
            $validType = 'reg';
            Log::warning("Using fallback courier for #{$order->transaction_id}: {$validCourier}/reg");
        }

        // 7. Buat order ke Biteship dengan courier+type yang sudah tervalidasi
        $orderBody = [
            'origin_contact_name' => 'Toko Kopi Sembilan',
            'origin_contact_phone' => '085336688839',
            'origin_address' => 'Kutorejo, Kec. Tuban, Kabupaten Tuban, Jawa Timur 62311',
            'origin_note' => 'Specialty Coffee Roastery',
            'origin_postal_code' => $originPostalCode,

            'destination_contact_name' => trim($order->first_name . ' ' . $order->last_name) ?: 'Pelanggan Toko Kopi 9',
            'destination_contact_phone' => preg_replace('/[^0-9]/', '', $order->phone ?: '081234567890'),
            'destination_contact_email' => $order->email ?: 'customer@tokokopisembilan.com',
            'destination_address' => $order->shipping_address ?: 'Alamat Pembeli',
            'destination_postal_code' => (int) $destPostalCode,

            'courier_company' => $validCourier,
            'courier_type' => $validType,
            'delivery_type' => 'now',
            'items' => $items,
        ];

        if ($areaId) {
            $orderBody['destination_area_id'] = $areaId;
        }

        Log::info("Creating Biteship order for #{$order->transaction_id}", [
            'courier' => $validCourier,
            'courier_type' => $validType,
            'destination_postal_code' => $destPostalCode,
            'destination_area_id' => $areaId,
        ]);

        try {
            $response = Http::withHeaders([
                'authorization' => $apiKey,
                'content-type' => 'application/json'
            ])->post("{$baseUrl}/orders", $orderBody);

            if ($response->successful()) {
                $data = $response->json();
                $biteshipOrderId = $data['id'] ?? null;
                $waybillId = $data['courier']['waybill_id']
                    ?? $data['courier']['tracking_id']
                    ?? $data['waybill_id']
                    ?? $data['courier_waybill_id']
                    ?? null;

                $order->biteship_order_id = $biteshipOrderId;
                $order->courier = $validCourier;
                $order->shipping_service = $validType;
                if ($waybillId) {
                    $order->tracking_number = $waybillId;
                }
                $order->status = 'Shipped';

                $events = $order->tracking_events ?? [];
                $events[] = [
                    'event' => 'order.created',
                    'status' => 'allocated',
                    'waybill_id' => $waybillId,
                    'note' => 'Order pengiriman dibuat di Biteship (' . strtoupper($validCourier) . ' ' . strtoupper($validType) . '). Resi: ' . ($waybillId ?: 'Menunggu kurir'),
                    'timestamp' => now()->toIso8601String()
                ];
                $order->tracking_events = $events;
                $order->tracking_synced_at = now();
                $order->save();

                Log::info("Biteship order CREATED for #{$order->transaction_id}", [
                    'biteship_order_id' => $biteshipOrderId,
                    'waybill_id' => $waybillId,
                ]);

                return [
                    'success' => true,
                    'message' => 'Pesanan Biteship berhasil dibuat via ' . strtoupper($validCourier) . ' ' . strtoupper($validType) . '!'
                        . ($waybillId ? ' Nomor Resi: ' . $waybillId : ' (Resi akan segera dikonfirmasi oleh kurir)'),
                    'waybill_id' => $waybillId,
                    'biteship_order_id' => $biteshipOrderId
                ];
            }

            $errorBody = $response->json();
            $errorMsg = $errorBody['error'] ?? $errorBody['message'] ?? $response->body();
            Log::error("Biteship order creation FAILED for #{$order->transaction_id}: " . $response->body());

            return [
                'success' => false,
                'message' => 'Gagal membuat order di Biteship: ' . $errorMsg,
                'waybill_id' => null
            ];
        } catch (\Exception $e) {
            Log::error("Biteship create order exception for #{$order->transaction_id}: " . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menghubungi API Biteship: ' . $e->getMessage(),
                'waybill_id' => null
            ];
        }
    }
}
