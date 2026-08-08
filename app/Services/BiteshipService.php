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
            if ($order->status === 'Awaiting Payment' || $order->status === 'Awaiting Verification' || $order->status === 'Paid' || $order->status === 'Packing') {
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

        // 3. API Key & Endpoint
        $apiKey = config('services.biteship.api_key');
        if (!$apiKey) {
            return [
                'success' => false,
                'message' => 'API Key Biteship belum dikonfigurasi di file .env (BITESHIP_API_KEY).',
                'waybill_id' => null
            ];
        }

        $originPostalCode = (int) config('services.biteship.origin_postal_code', 62311);

        // Parse items
        $items = [];
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            $name = $product ? $product->name : $item->product_name;
            $selectedSize = $item->grind_size ?? '100gr';
            
            // Estimasi berat dalam gram
            $weight = 100;
            if (preg_match('/(\d+)\s*(gr|g|gram|kg)/i', $selectedSize, $m)) {
                $num = (int)$m[1];
                $unit = strtolower($m[2]);
                $weight = ($unit === 'kg') ? $num * 1000 : $num;
            }

            $items[] = [
                'name' => $name . ' (' . $selectedSize . ')',
                'description' => 'Coffee Product',
                'value' => (float) $item->price,
                'quantity' => (int) $item->quantity,
                'weight' => max(50, $weight)
            ];
        }

        if (empty($items)) {
            $items[] = [
                'name' => 'Produk Kopi Sembilan',
                'description' => 'Specialty Coffee',
                'value' => (float) $order->subtotal,
                'quantity' => 1,
                'weight' => 500
            ];
        }

        $courierCode = strtolower(trim($order->courier ?: 'jne'));
        $rawService = strtolower(trim($order->shipping_service ?: 'reg'));

        // Normalisasi kode courier_type resmi Biteship
        $primaryType = $rawService;
        if (str_contains($rawService, '|')) {
            $parts = explode('|', $rawService);
            $primaryType = trim($parts[0]);
        }

        // Map nama populer ke kode resmi Biteship
        if (str_contains($primaryType, 'reg')) {
            $primaryType = 'reg';
        } elseif (str_contains($primaryType, 'ctc')) {
            $primaryType = 'ctc';
        } elseif (str_contains($primaryType, 'yes')) {
            $primaryType = 'yes';
        } elseif (str_contains($primaryType, 'ez')) {
            $primaryType = 'ez';
        } else {
            $primaryType = preg_replace('/[^a-z0-9_]/', '', $primaryType);
            if (empty($primaryType)) {
                $primaryType = 'reg';
            }
        }

        // Daftar fallback kandidat type jika type utama tidak didukung oleh lokasi tujuan/asal
        $candidateTypes = array_unique([$primaryType, 'reg', 'ctc', 'standard']);

        $destPostalCode = preg_replace('/[^0-9]/', '', (string) $order->postal_code);
        if (empty($destPostalCode)) {
            $destPostalCode = '62311';
        }

        $baseUrl = config('services.biteship.base_url', 'https://api.biteship.com/v1');
        $endpoint = rtrim($baseUrl, '/') . '/orders';

        $lastErrorMsg = '';
        $lastResponse = null;

        foreach ($candidateTypes as $typeToTry) {
            $body = [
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
                'destination_area_id' => $order->biteship_area_id,

                'courier_company' => $courierCode,
                'courier_type' => $typeToTry,
                'delivery_type' => 'now',
                'items' => $items,
            ];

            try {
                $response = Http::withHeaders([
                    'authorization' => $apiKey,
                    'content-type' => 'application/json'
                ])->post($endpoint, $body);

                $lastResponse = $response;

                if ($response->successful()) {
                    $data = $response->json();
                    $biteshipOrderId = $data['id'] ?? null;
                    $waybillId = $data['courier']['waybill_id'] 
                        ?? $data['courier']['tracking_id'] 
                        ?? $data['waybill_id'] 
                        ?? $data['courier_waybill_id'] 
                        ?? null;

                    $order->biteship_order_id = $biteshipOrderId;
                    if ($waybillId) {
                        $order->tracking_number = $waybillId;
                    }
                    $order->status = 'Shipped';

                    // Tambahkan event ke riwayat tracking
                    $events = $order->tracking_events ?? [];
                    $events[] = [
                        'event' => 'order.created',
                        'status' => 'allocated',
                        'waybill_id' => $waybillId,
                        'note' => 'Order pengiriman otomatis dibuat di Biteship. Resi: ' . ($waybillId ?: 'Menunggu kurir'),
                        'timestamp' => now()->toIso8601String()
                    ];
                    $order->tracking_events = $events;
                    $order->tracking_synced_at = now();

                    $order->save();

                    Log::info("Biteship order created successfully for Order #{$order->transaction_id}", [
                        'biteship_order_id' => $biteshipOrderId,
                        'waybill_id' => $waybillId,
                        'courier_type' => $typeToTry
                    ]);

                    return [
                        'success' => true,
                        'message' => 'Pesanan Biteship berhasil dibuat!' . ($waybillId ? ' Nomor Resi: ' . $waybillId : ''),
                        'waybill_id' => $waybillId,
                        'biteship_order_id' => $biteshipOrderId
                    ];
                }

                $errorBody = $response->json();
                $lastErrorMsg = $errorBody['error'] ?? $errorBody['message'] ?? $response->body();
                Log::warning("Biteship create order retry for type '{$typeToTry}': " . $response->body());

                // Jika error bukan karena 'service type does not exist', jangan retry type lain
                if (stripos($lastErrorMsg, 'service type') === false && stripos($lastErrorMsg, 'does not exist') === false) {
                    break;
                }
            } catch (\Exception $e) {
                $lastErrorMsg = $e->getMessage();
                Log::error("Biteship create order exception for #{$order->transaction_id}: " . $e->getMessage());
                break;
            }
        }

        return [
            'success' => false,
            'message' => 'Gagal membuat order di Biteship: ' . ($lastErrorMsg ?: 'Courier service type does not exist'),
            'waybill_id' => null
        ];
    }
}
