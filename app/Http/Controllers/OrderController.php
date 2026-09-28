<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Courier;
use App\Support\SimplePdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Menampilkan halaman formulir checkout.
     */
    public function checkout()
    {
        $serverCart = $this->cartPayload();

        // Guard: Periksa apakah ada produk di keranjang yang stoknya habis / SOLD OUT / quantity > stock
        $invalidItems = [];
        $syncStockMap = [];

        foreach ($serverCart as $item) {
            $product = Product::find($item['id']);
            if (!$product || $product->status === 'SOLD OUT' || $product->stock <= 0) {
                $invalidItems[] = "Produk '" . ($item['name'] ?? 'Kopi') . "' saat ini sedang habis (SOLD OUT).";
                $syncStockMap[$item['id']] = ['stock' => 0, 'status' => 'SOLD OUT'];
            } elseif ($product->stock < $item['quantity']) {
                $invalidItems[] = "Stok '" . ($item['name'] ?? 'Kopi') . "' tersisa {$product->stock}, namun dipesan {$item['quantity']}.";
                $syncStockMap[$item['id']] = ['stock' => $product->stock, 'status' => $product->status];
            }
        }

        if (!empty($invalidItems)) {
            return redirect()->route('cart')
                ->with('sync_products_stock', $syncStockMap)
                ->withErrors(['cart_error' => implode(' ', $invalidItems)]);
        }

        return view('checkout', compact('serverCart'));
    }

    /**
     * Memproses pesanan masuk, menyimpan ke database, dan menghitung nominal belanja & ongkir secara aman.
     */
    public function process(CheckoutRequest $request)
    {
        $cartItems = $this->cartPayload();
        if (empty($cartItems)) {
            $cartItems = json_decode($request->cart_data, true);
        }

        if (!$cartItems || count($cartItems) === 0) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['cart_data' => 'Keranjang belanja Anda kosong. Silakan tambahkan produk terlebih dahulu.']);
        }

        // Bungkus dalam database transaction untuk keamanan integrasi data
        DB::beginTransaction();

        try {
            $subtotal = 0;
            $itemsToSave = [];
            $totalWeight = 0;

            // Validasi produk dan hitung subtotal secara aman (mencegah manipulasi harga dari sisi client)
            foreach ($cartItems as $item) {
                $product = Product::find($item['id']);
                
                if (!$product) {
                    throw new \Exception("Produk dengan ID {$item['id']} tidak ditemukan.");
                }

                if ($product->status === 'SOLD OUT') {
                    throw new \Exception("Produk '{$product->name}' saat ini sedang habis.");
                }

                $selectedSize = $item['grind_size'] ?? '100gr';
                $price = $product->price;

                // Temukan harga dari array sizes JSON jika tersedia
                if ($product->sizes && is_array($product->sizes)) {
                    foreach ($product->sizes as $sizeOption) {
                        if ($sizeOption['size'] === $selectedSize) {
                            $price = (float) $sizeOption['price'];
                            break;
                        }
                    }
                }

                $quantity = (int) $item['quantity'];
                
                if ($product->stock < $quantity) {
                    throw new \Exception("Stok produk '{$product->name}' tidak mencukupi. Tersedia: {$product->stock}, dipesan: {$quantity}.");
                }

                $itemTotal = $price * $quantity;
                $subtotal += $itemTotal;

                // Hitung berat total dalam gram
                $totalWeight += $this->parseWeightInGrams($selectedSize) * $quantity;

                // Siapkan data item untuk disimpan nanti
                $itemsToSave[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'grind_size' => $selectedSize,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            if ($totalWeight <= 0) {
                $totalWeight = 1000;
            }

            // Validasi ongkir di backend menggunakan Biteship (Area ID)
            $isPickup = $request->delivery_method === 'pickup';
            $verifiedCost = null;
            $verifiedService = null;
            $shippingCost = 0;

            if (!$isPickup) {
                if (config('services.biteship.mock', false)) {
                    $mockCosts = $this->getMockCosts($request->courier, $totalWeight);
                    foreach ($mockCosts as $c) {
                        if (strtolower($c['service']) === strtolower($request->shipping_service)) {
                            $verifiedCost = (float) $c['price'];
                            $verifiedService = $c['service'];
                            break;
                        }
                    }
                } else {
                    $apiKey = config('services.biteship.api_key');
                    $baseUrl = config('services.biteship.base_url', 'https://api.biteship.com/v1');
                    $endpoint = rtrim($baseUrl, '/') . '/rates';
                    if (substr($endpoint, -6) === '/rates') {
                        $endpoint .= '/couriers';
                    }

                    if ($apiKey && $request->postal_code) {
                        try {
                            $destPostalCode = (int) $request->postal_code;
                            $originPostalCode = 62311; // Kode pos toko (Tuban)

                            // Map items
                            $items = [];
                            foreach ($cartItems as $item) {
                                $product = Product::find($item['id']);
                                $name = $product ? $product->name : $item['name'];
                                $selectedSize = $item['grind_size'] ?? '100gr';
                                $weight = $this->parseWeightInGrams($selectedSize);
                                $price = $product ? $product->price : (float) $item['price'];
                                if ($product && $product->sizes && is_array($product->sizes)) {
                                    foreach ($product->sizes as $sizeOption) {
                                        if ($sizeOption['size'] === $selectedSize) {
                                            $price = (float) $sizeOption['price'];
                                            break;
                                        }
                                    }
                                }

                                $items[] = [
                                    'name' => $name . ' (' . $selectedSize . ')',
                                    'quantity' => (int) $item['quantity'],
                                    'value' => (float) $price,
                                    'weight' => $weight
                                ];
                            }

                            $activeCouriers = Courier::where('is_active', true)->pluck('code')->implode(',');
                            if (empty($activeCouriers)) {
                                $activeCouriers = 'jne,jnt';
                            }
                            $response = Http::withHeaders([
                                'authorization' => $apiKey
                            ])->post($endpoint, [
                                'origin_postal_code' => $originPostalCode,
                                'destination_postal_code' => $destPostalCode,
                                'couriers' => $activeCouriers,
                                'items' => $items,
                            ]);

                            if ($response->successful()) {
                                $data = $response->json();
                                $pricings = $data['pricing'] ?? $data['data']['pricing'] ?? [];
                                $chosenCourier = strtolower($request->courier);
                                $chosenService = strtolower($request->shipping_service);

                                foreach ($pricings as $pricing) {
                                    $serviceName = $pricing['courier_service_name'] ?? $pricing['courier_service_code'];
                                    if (strtolower($pricing['courier_code']) === $chosenCourier && strtolower($serviceName) === $chosenService) {
                                        $verifiedCost = (float) ($pricing['price'] ?? 0);
                                        $verifiedService = $serviceName;
                                        break;
                                    }
                                }
                            }
                        } catch (\Exception $e) {
                            Log::error('Biteship validation failed: ' . $e->getMessage());
                        }
                    }
                }

                // Jika berhasil diverifikasi, gunakan verified cost, jika gagal, gunakan cost dari request
                $shippingCost = $verifiedCost !== null ? $verifiedCost : (float) $request->shipping_cost;

                if ($shippingCost < 0) {
                    $shippingCost = 0;
                }
            } else {
                $shippingCost = 0;
            }

            $coupon = null;
            $discountAmount = 0;
            if ($request->filled('coupon_code')) {
                $coupon = Coupon::where('code', strtoupper(trim($request->coupon_code)))->first();
                if (!$coupon) {
                    throw new \Exception('Kode promo tidak ditemukan.');
                }

                $discountAmount = $coupon->discountFor($subtotal);
                if ($discountAmount <= 0) {
                    throw new \Exception('Kode promo tidak berlaku untuk pesanan ini.');
                }
            }

            $totalPaid = max(0, $subtotal - $discountAmount) + $shippingCost;

            // Generate Transaction ID unik berformat KS9-****** (6 digit angka acak)
            do {
                $transactionId = 'KS9-' . mt_rand(100000, 999999);
                $exists = Order::where('transaction_id', $transactionId)->exists();
            } while ($exists);

            if ($isPickup) {
                $courierVal = 'pickup';
                $serviceVal = 'pickup';
                $shippingAddress = "Ambil di Toko (Local Pickup)";
                $city = "Tuban";
                $postalCode = "62311";
                $areaId = null;
                $areaName = null;
            } else {
                $courierVal = $request->courier;
                $serviceVal = $request->shipping_service;
                $shippingAddress = $request->address;
                $city = $request->city;
                $postalCode = $request->postal_code;
                $areaId = $request->biteship_area_id;
                $areaName = $request->biteship_area_name;
            }

            $order = Order::create([
                'transaction_id' => $transactionId,
                'user_id' => Auth::id(),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'shipping_address' => $shippingAddress,
                'city' => $city,
                'postal_code' => $postalCode,
                'biteship_area_id' => $areaId,
                'biteship_area_name' => $areaName,
                'order_notes' => $request->order_notes, // Catatan murni dari user
                'payment_method' => $request->payment,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'coupon_code' => $coupon?->code,
                'discount_amount' => $discountAmount,
                'total_paid' => $totalPaid,
                'status' => 'Awaiting Payment',
                'courier' => $courierVal,
                'shipping_service' => $serviceVal,
            ]);

            // Simpan detail Order Items & kurangi stok
            foreach ($itemsToSave as $itemData) {
                $order->items()->create($itemData);
                
                $product = Product::find($itemData['product_id']);
                if ($product) {
                    $newStock = max(0, $product->stock - $itemData['quantity']);
                    $updateData = ['stock' => $newStock];
                    if ($newStock === 0) {
                        $updateData['status'] = 'SOLD OUT';
                    }
                    $product->update($updateData);
                }
            }

            if ($coupon) {
                $coupon->increment('used_count');
            }

            // Update profile address if logged in
            if (\Illuminate\Support\Facades\Auth::check()) {
                if (!$isPickup) {
                    \Illuminate\Support\Facades\Auth::user()->update([
                        'phone' => $request->phone,
                        'address' => $request->address,
                        'city' => $request->city,
                        'postal_code' => $request->postal_code,
                        'biteship_area_id' => $request->biteship_area_id,
                        'biteship_area_name' => $request->biteship_area_name,
                    ]);
                } else {
                    \Illuminate\Support\Facades\Auth::user()->update([
                        'phone' => $request->phone,
                    ]);
                }
            }

            DB::commit();

            $this->clearCart();

            // Kirim email konfirmasi ke pelanggan
            try {
                \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderCreated($order));
            } catch (\Exception $mailEx) {
                Log::error('Mail Sending Failed: ' . $mailEx->getMessage());
            }

            // Kirim notifikasi WhatsApp ke Owner Toko Kopi Sembilan
            try {
                $waGatewayUrl = env('WA_GATEWAY_URL', 'https://web-production-a534e.up.railway.app');
                $waGatewaySecret = env('WA_GATEWAY_SECRET', 'kopi9_wa_secret_2026');
                $rawOwnerPhone = env('WA_OWNER_PHONE', '628132869806');
                $ownerPhones = array_filter(array_map('trim', explode(',', $rawOwnerPhone)));
                if (empty($ownerPhones)) {
                    $ownerPhones = ['628132869806'];
                }

                if ($waGatewayUrl && $waGatewaySecret) {
                    $itemsText = collect($itemsToSave)->map(function ($it) {
                        return "- {$it['quantity']}x {$it['product_name']}";
                    })->implode("\n");

                    $payloadData = [
                        'transaction_id' => $order->transaction_id,
                        'customer_name' => trim($order->first_name . ' ' . $order->last_name),
                        'customer_phone' => $order->phone,
                        'total_paid' => (float) $order->total_paid,
                        'payment_method' => $order->payment_method,
                        'courier_display' => $order->courier . ' (' . $order->shipping_service . ')',
                        'items_list' => $itemsText ?: '- Produk Pesanan Kopi',
                        'shipping_address' => $order->shipping_address . ', ' . $order->city,
                    ];

                    foreach ($ownerPhones as $phone) {
                        \Illuminate\Support\Facades\Http::timeout(5)->withToken($waGatewaySecret)->post("{$waGatewayUrl}/send-template", [
                            'type' => 'new_order_owner',
                            'phone' => $phone,
                            'data' => $payloadData,
                        ]);
                    }
                }
            } catch (\Exception $waEx) {
                Log::warning('WhatsApp Notification Failed: ' . $waEx->getMessage());
            }


            // Kembalikan respons redirect sukses ke halaman pembayaran
            return redirect()->route('order.payment', $order->uuid)
                ->with('checkout_success', 'Pesanan Anda berhasil dikonfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Error: ' . $e->getMessage());
            
            $productsStock = Product::select('id', 'name', 'stock', 'status')->get()->keyBy('id')->toArray();
            
            return redirect()->back()
                ->withInput()
                ->with('sync_products_stock', $productsStock)
                ->withErrors(['error' => 'Gagal memproses pesanan: ' . $e->getMessage()]);
        }
    }

    public function payment($uuid)
    {
        $order = Order::with('items.product')
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (!in_array((string) $order->status, ['Awaiting Payment', 'Awaiting Verification'])) {
            return redirect()->route('order.tracking', ['uuid' => $order->uuid]);
        }

        $qrisPayload = \App\Services\QrisDinamisService::generateDynamicPayload(null, $order->total_paid);

        return view('payment', compact('order', 'qrisPayload'));
    }

    public function tracking($uuid, Request $request)
    {
        $order = Order::with('items.product')
            ->where('uuid', $uuid)
            ->firstOrFail();

        $force = $request->has('refresh_tracking') || $request->has('refresh');
        $this->syncTracking($order, $force);

        return view('shipping', compact('order'));
    }

    public function uploadPaymentProof(Request $request, $uuid)
    {
        $order = Order::where('uuid', $uuid)->firstOrFail();

        if (!in_array((string) $order->status, ['Awaiting Payment', 'Awaiting Verification'])) {
            throw ValidationException::withMessages([
                'payment_proof' => __trans(
                    'Bukti pembayaran tidak dapat diubah karena pesanan sudah diproses.',
                    'The payment proof cannot be changed because the order has been processed.'
                ),
            ]);
        }

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:2048'],
        ]);

        $file = $request->file('payment_proof');
        $filename = (string) \Illuminate\Support\Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());

        $previousPath = $order->payment_proof_path;
        $path = $file->storeAs('payment-proofs', $filename, 'public');

        $order->update([
            'payment_proof_path' => $path,
            'payment_proof_uploaded_at' => now(),
            'status' => 'Awaiting Verification',
        ]);

        if ($previousPath && $previousPath !== $path) {
            Storage::disk('public')->delete($previousPath);
        }

        return redirect()->back()->with(
            'confirm_success',
            __trans(
                'Bukti pembayaran berhasil diunggah dan terbaca oleh sistem. Menunggu verifikasi tim kami.',
                'Your payment proof was successfully uploaded and read by the system. Awaiting verification.'
            )
        )->with('payment_proof_success', true);
    }

    public function confirmPayment($uuid)
    {
        try {
            $order = Order::where('uuid', $uuid)->firstOrFail();

            // Hanya ubah status jika saat ini masih Awaiting Payment
            if ((string) $order->status === 'Awaiting Payment') {
                $order->update([
                    'status' => 'Awaiting Verification'
                ]);
                return redirect()->route('order.tracking', $uuid)->with('confirm_success', __trans('Konfirmasi pembayaran berhasil dikirim. Menunggu verifikasi admin.', 'Payment confirmation sent successfully. Awaiting admin verification.'));
            }

            return redirect()->route('order.tracking', $uuid);
        } catch (\Throwable $e) {
            Log::error('confirmPayment error: ' . $e->getMessage());
            return redirect()->route('order.tracking', $uuid)->with('confirm_success', __trans('Konfirmasi pembayaran telah diterima. Menunggu verifikasi admin.', 'Payment confirmation received. Awaiting admin verification.'));
        }
    }

    public function downloadInvoice($uuid, Request $request)
    {
        @ini_set('memory_limit', '256M');
        @ini_set('max_execution_time', '120');

        $order = Order::with('items')->where('uuid', $uuid)->firstOrFail();

        // Pastikan direktori storage/fonts tersedia untuk cache Dompdf
        $fontDir = storage_path('fonts');
        if (!file_exists($fontDir)) {
            @mkdir($fontDir, 0755, true);
        }

        $logoPath = public_path('images/logo_toko_kopi_9.png');
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';

        // Jika minta pratinjau/cetak versi HTML dari browser (?view=1 atau ?print=1)
        if ($request->has('view') || $request->has('print')) {
            return response()->view('pdf.invoice', compact('order', 'logoBase64'));
        }

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', compact('order', 'logoBase64'));
            $pdf->setPaper('a4', 'portrait');
            
            // Set options satu per satu untuk kompatibilitas penuh Dompdf
            $pdf->setOption('fontDir', $fontDir);
            $pdf->setOption('fontCache', $fontDir);
            $pdf->setOption('isRemoteEnabled', true);
            $pdf->setOption('isHtml5ParserEnabled', true);
            $pdf->setOption('chroot', realpath(base_path()));

            $filename = 'invoice-' . strtolower($order->transaction_id) . '.pdf';

            if ($request->has('stream')) {
                return $pdf->stream($filename);
            }

            return $pdf->download($filename);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Invoice PDF generation exception: ' . $e->getMessage(), [
                'uuid' => $uuid,
                'trace' => $e->getTraceAsString()
            ]);

            // Fallback: Tampilkan invoice versi HTML siap cetak jika PDF engine bermasalah
            return response()->view('pdf.invoice', compact('order', 'logoBase64'));
        }
    }

    public function showTrackingForm()
    {
        return view('tracking_lookup');
    }

    public function findOrder(Request $request)
    {
        $request->validate([
            'transaction_id' => ['required', 'string'],
            'email_or_phone' => ['required', 'string'],
        ]);

        $transactionId = strtoupper(trim($request->transaction_id));
        $emailOrPhone = trim($request->email_or_phone);

        // Normalisasi nomor telepon
        $cleanInput = preg_replace('/[^0-9]/', '', $emailOrPhone);

        $order = Order::where(function ($q) use ($transactionId) {
            $q->where('transaction_id', $transactionId)
              ->orWhere('transaction_id', strtolower($transactionId));
        })
        ->where(function ($query) use ($emailOrPhone, $cleanInput) {
            $query->where('email', $emailOrPhone)
                  ->orWhere('email', strtolower($emailOrPhone))
                  ->orWhere('phone', $emailOrPhone);
            
            if (!empty($cleanInput)) {
                // Konversi 628... ke 08...
                if (str_starts_with($cleanInput, '62')) {
                    $altPhone = '0' . substr($cleanInput, 2);
                    $query->orWhere('phone', $altPhone)
                          ->orWhere('phone', $cleanInput);
                } 
                // Konversi 08... ke 628...
                elseif (str_starts_with($cleanInput, '0')) {
                    $altPhone = '62' . substr($cleanInput, 1);
                    $query->orWhere('phone', $altPhone)
                          ->orWhere('phone', $cleanInput);
                }
                
                $query->orWhere('phone', $cleanInput);
            }
        })
        ->first();

        if (!$order) {
            return back()
                ->withErrors(['tracking_error' => 'Pesanan tidak ditemukan. Pastikan data yang dimasukkan benar.'])
                ->withInput();
        }

        if (empty($order->uuid)) {
            $order->uuid = (string) \Illuminate\Support\Str::uuid();
            $order->save();
        }

        return redirect()->route('order.tracking', $order->uuid);
    }

    /**
     * Mengambil daftar kota (legacy stub).
     */
    public function getCities()
    {
        return response()->json([
            'success' => true,
            'data' => []
        ]);
    }

    /**
     * Mencari area Biteship berdasarkan input teks (Kecamatan, Kota, Kode Pos).
     */
    public function searchAreas(Request $request)
    {
        $input = $request->query('input');
        if (strlen($input) < 3) {
            return response()->json([
                'success' => true,
                'areas' => []
            ]);
        }

        if (config('services.biteship.mock', false)) {
            // Mock response untuk area search jika Biteship di-mock
            $mockAreas = [
                [
                    'id' => 'ID-JA-TU-TU-DO',
                    'name' => 'Kutorejo, Tuban, Jawa Timur. 62311',
                    'postal_code' => '62311',
                    'administrative_division_level_1_name' => 'Jawa Timur',
                    'administrative_division_level_2_name' => 'Tuban',
                ],
                [
                    'id' => 'ID-JA-SU-SU-MA',
                    'name' => 'Margorejo, Wonocolo, Surabaya, Jawa Timur. 60238',
                    'postal_code' => '60238',
                    'administrative_division_level_1_name' => 'Jawa Timur',
                    'administrative_division_level_2_name' => 'Surabaya',
                ],
                [
                    'id' => 'ID-JK-JA-KE-BA',
                    'name' => 'Kebayoran Baru, Jakarta Selatan, DKI Jakarta. 12110',
                    'postal_code' => '12110',
                    'administrative_division_level_1_name' => 'DKI Jakarta',
                    'administrative_division_level_2_name' => 'Jakarta Selatan',
                ]
            ];

            // Filter sederhana
            $filtered = array_filter($mockAreas, function($area) use ($input) {
                return stripos($area['name'], $input) !== false || stripos((string)$area['postal_code'], $input) !== false;
            });

            return response()->json([
                'success' => true,
                'areas' => array_values($filtered)
            ]);
        }

        $apiKey = config('services.biteship.api_key');
        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'API Key Biteship belum dikonfigurasi.'
            ]);
        }

        try {
            $response = Http::withHeaders(['authorization' => $apiKey])
                ->get("https://api.biteship.com/v1/maps/areas", [
                    'countries' => 'ID',
                    'input' => $input
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'success' => true,
                    'areas' => $data['areas'] ?? []
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal memanggil API Biteship: ' . $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('Biteship Search Areas Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat mencari area.'
            ]);
        }
    }

    /**
     * Menghitung ongkos kirim berdasarkan berat belanjaan & area ID tujuan menggunakan Biteship.
     */
    public function calculateShipping(Request $request)
    {
        $request->validate([
            'biteship_area_id' => ['nullable', 'string'],
            'destination_postal_code' => ['nullable', 'string'],
            'cart_data' => ['required', 'string'],
        ]);

        if (config('services.biteship.mock', false)) {
            $cartData = json_decode($request->cart_data, true) ?? [];
            $totalWeight = 0;
            foreach ($cartData as $item) {
                $product = Product::find($item['id'] ?? null);
                if ($product) {
                    $selectedSize = $item['grind_size'] ?? '100gr';
                    $quantity = (int) ($item['quantity'] ?? 1);
                    $totalWeight += $this->parseWeightInGrams($selectedSize) * $quantity;
                }
            }
            if ($totalWeight <= 0) {
                $totalWeight = 1000;
            }

            $couriers = Courier::where('is_active', true)->pluck('code')->toArray();
            if (empty($couriers)) {
                $couriers = ['jne', 'jnt', 'sicepat'];
            }
            $rates = [];
            foreach ($couriers as $courier) {
                $mockCosts = $this->getMockCosts($courier, $totalWeight);
                foreach ($mockCosts as $c) {
                    $rates[] = [
                        'courier' => $courier,
                        'service' => $c['service'],
                        'cost' => (float) $c['price'],
                        'etd' => '1 - 3 Hari'
                    ];
                }
            }
            return response()->json([
                'success' => true,
                'rates' => $rates
            ]);
        }

        $apiKey = config('services.biteship.api_key');
        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'API Key Biteship belum dikonfigurasi.'
            ]);
        }

        $cartItems = json_decode($request->cart_data, true);
        if (empty($cartItems)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja kosong.'
            ]);
        }

        // Hitung total berat dalam gram & siapkan list item
        $totalWeight = 0;
        $items = [];
        foreach ($cartItems as $item) {
            $product = Product::find($item['id']);
            $name = $product ? $product->name : $item['name'];
            $selectedSize = $item['grind_size'] ?? '100gr';
            $weight = $this->parseWeightInGrams($selectedSize);
            
            $price = $product ? $product->price : (float) $item['price'];
            if ($product && $product->sizes && is_array($product->sizes)) {
                foreach ($product->sizes as $sizeOption) {
                    if ($sizeOption['size'] === $selectedSize) {
                        $price = (float) $sizeOption['price'];
                        break;
                    }
                }
            }

            $items[] = [
                'name' => $name . ' (' . $selectedSize . ')',
                'quantity' => (int) $item['quantity'],
                'value' => (float) $price,
                'weight' => $weight
            ];
            $totalWeight += $weight * (int) $item['quantity'];
        }

        $baseUrl = config('services.biteship.base_url', 'https://api.biteship.com/v1');
        $endpoint = rtrim($baseUrl, '/') . '/rates';
        if (substr($endpoint, -6) === '/rates') {
            $endpoint .= '/couriers';
        }

        try {
            $destPostalCode = preg_replace('/[^0-9]/', '', (string) $request->destination_postal_code);
            
            // Ekstraksi kode pos 5 digit dari area ID atau data request jika tersedia
            if (empty($destPostalCode) && !empty($request->biteship_area_id)) {
                if (preg_match('/\b\d{5}\b/', $request->biteship_area_id, $matches)) {
                    $destPostalCode = $matches[0];
                }
            }

            if (empty($destPostalCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kode pos tujuan belum diisi. Silakan pilih wilayah dari daftar pencarian.'
                ]);
            }

            $originPostalCode = (int) config('services.biteship.origin_postal_code', 62311);

            $activeCouriers = Courier::where('is_active', true)->pluck('code')->implode(',');
            if (empty($activeCouriers)) {
                $activeCouriers = 'jne,jnt,sicepat';
            }

            // Gunakan origin_postal_code & destination_postal_code yang dinamis & aman dari config/request
            $biteshipBody = [
                'origin_postal_code' => $originPostalCode,
                'destination_postal_code' => (int) $destPostalCode,
                'couriers' => $activeCouriers,
                'items' => $items,
            ];

            $response = Http::withHeaders([
                'authorization' => $apiKey
            ])->post($endpoint, $biteshipBody);

            if ($response->successful()) {
                $data = $response->json();
                $pricings = $data['pricing'] ?? $data['data']['pricing'] ?? [];
                
                $rates = [];
                foreach ($pricings as $pricing) {
                    $serviceCode = strtolower($pricing['courier_service_code'] ?? 'reg');
                    $serviceName = $pricing['courier_service_name'] ?? strtoupper($serviceCode);
                    
                    $rates[] = [
                        'courier' => strtolower($pricing['courier_code']),
                        'service' => $serviceCode,
                        'service_name' => $serviceName,
                        'cost' => (float) ($pricing['price'] ?? 0),
                        'etd' => $pricing['duration'] ?? ''
                    ];
                }

                return response()->json([
                    'success' => true,
                    'rates' => $rates
                ]);
            }

            $errorBody = $response->json();
            $errorCode = $errorBody['code'] ?? null;
            $errorMsg = $errorBody['error'] ?? 'Gagal mendapatkan tarif pengiriman.';
            Log::error('Biteship Rates API error: ' . $response->body());

            // Code 40001010: No courier available for the requested location
            if ($errorCode === 40001010) {
                return response()->json([
                    'success' => false,
                    'code' => $errorCode,
                    'message' => 'Tidak ada kurir yang tersedia untuk wilayah ini. Coba wilayah lain atau gunakan tombol WhatsApp untuk memesan.'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $errorMsg
            ]);
        } catch (\Exception $e) {
            Log::error('Biteship Rates Exception: ' . $e->getMessage());
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mendapatkan tarif pengiriman dari Biteship.'
        ]);
    }

    /**
     * Mem-parse string berat ke gram (misal: 100gr -> 100, 1kg -> 1000).
     */
    private function parseWeightInGrams($sizeString)
    {
        $sizeString = strtolower(trim($sizeString));

        if (strpos($sizeString, 'kg') !== false) {
            $num = (float) str_replace('kg', '', $sizeString);
            return (int) ($num * 1000);
        }

        if (strpos($sizeString, 'gr') !== false) {
            return (int) str_replace('gr', '', $sizeString);
        }

        if (strpos($sizeString, 'g') !== false) {
            return (int) str_replace('g', '', $sizeString);
        }

        $val = (int) $sizeString;
        return $val > 0 ? $val : 250;
    }

    /**
     * Data mock biaya pengiriman Biteship untuk development.
     */
    private function getMockCosts($courier, $totalWeight = 1000)
    {
        $weightKg = max(1, (int) ceil($totalWeight / 1000));
        $courier = strtolower($courier);
        if ($courier === 'jne') {
            return [
                ['service' => 'REG', 'price' => 15000 * $weightKg],
                ['service' => 'OKE', 'price' => 12000 * $weightKg],
            ];
        } elseif ($courier === 'jnt') {
            return [
                ['service' => 'EZ', 'price' => 14000 * $weightKg],
                ['service' => 'ECO', 'price' => 11000 * $weightKg],
            ];
        } elseif ($courier === 'sicepat') {
            return [
                ['service' => 'SIUNTUNG', 'price' => 13000 * $weightKg],
                ['service' => 'HALU', 'price' => 10000 * $weightKg],
            ];
        }
        return [];
    }

    private function cartPayload(): array
    {
        $items = CartItem::with('product')
            ->when(Auth::check(), fn ($query) => $query->where('user_id', Auth::id()))
            ->unless(Auth::check(), fn ($query) => $query->where('session_id', session()->getId()))
            ->get();

        return $items->filter(fn ($item) => $item->product)
            ->map(function ($item) {
                $product = $item->product;
                $price = (float) $product->price;
                foreach (($product->sizes ?? []) as $size) {
                    if (($size['size'] ?? null) === $item->grind_size) {
                        $price = (float) $size['price'];
                    }
                }

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $price,
                    'grind_size' => $item->grind_size,
                    'quantity' => $item->quantity,
                    'image' => $product->image_url,
                    'stock' => (int) $product->stock,
                    'status' => $product->status,
                ];
            })->values()->all();
    }

    private function clearCart(): void
    {
        CartItem::when(Auth::check(), fn ($query) => $query->where('user_id', Auth::id()))
            ->unless(Auth::check(), fn ($query) => $query->where('session_id', session()->getId()))
            ->delete();
    }

    private function syncTracking(Order $order, bool $force = false): void
    {
        if (!$order->tracking_number || !$order->courier || $order->courier === 'pickup') {
            return;
        }

        if (!$force && $order->tracking_synced_at && $order->tracking_synced_at->gt(now()->subMinutes(10))) {
            return;
        }

        if (config('services.biteship.mock', false)) {
            $order->update([
                'tracking_events' => [
                    ['datetime' => now()->subHours(4)->toDateTimeString(), 'status' => 'Paket diterima kurir', 'note' => 'Tuban'],
                    ['datetime' => now()->subHour()->toDateTimeString(), 'status' => 'Dalam perjalanan', 'note' => 'Transit hub'],
                ],
                'tracking_synced_at' => now(),
            ]);
            return;
        }

        $apiKey = config('services.biteship.api_key');
        if (!$apiKey) {
            return;
        }

        $rawCourier = strtolower(trim($order->courier));
        $cleanCourier = 'jne';
        if (str_contains($rawCourier, 'j&t') || str_contains($rawCourier, 'jnt')) {
            $cleanCourier = 'jnt';
        } elseif (str_contains($rawCourier, 'sicepat')) {
            $cleanCourier = 'sicepat';
        } elseif (str_contains($rawCourier, 'anteraja')) {
            $cleanCourier = 'anteraja';
        } elseif (str_contains($rawCourier, 'ninja')) {
            $cleanCourier = 'ninja';
        } elseif (str_contains($rawCourier, 'tiki')) {
            $cleanCourier = 'tiki';
        } elseif (str_contains($rawCourier, 'pos')) {
            $cleanCourier = 'pos';
        } elseif (str_contains($rawCourier, 'lion')) {
            $cleanCourier = 'lion';
        } elseif (str_contains($rawCourier, 'idexpress')) {
            $cleanCourier = 'idexpress';
        } else {
            $cleanCourier = preg_replace('/[^a-z0-9]/', '', strtolower(explode(' ', $rawCourier)[0]));
            if (empty($cleanCourier)) {
                $cleanCourier = 'jne';
            }
        }

        try {
            $baseUrl = rtrim(config('services.biteship.base_url', 'https://api.biteship.com/v1'), '/');
            $response = Http::withHeaders(['authorization' => $apiKey])
                ->get($baseUrl . '/trackings/' . urlencode(trim($order->tracking_number)) . '/couriers/' . urlencode($cleanCourier));

            if (!$response->successful()) {
                Log::warning('Biteship tracking failed for ' . $order->tracking_number . ': ' . $response->body());
                return;
            }

            $data = $response->json();
            $history = $data['history'] ?? $data['data']['history'] ?? [];
            if (!empty($history) && is_array($history)) {
                $events = collect($history)->map(fn ($event) => [
                    'datetime' => $event['updated_at'] ?? $event['created_at'] ?? $event['datetime'] ?? null,
                    'status' => $event['status'] ?? $event['message'] ?? 'Update pengiriman',
                    'note' => $event['note'] ?? $event['location'] ?? '',
                ])->values()->all();

                $order->update([
                    'tracking_events' => $events,
                    'tracking_synced_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Biteship tracking exception: ' . $e->getMessage());
        }
    }

    public function confirmDelivery($uuid)
    {
        $order = Order::where('uuid', $uuid)->firstOrFail();
        
        if ((string) $order->status === 'Shipped') {
            $order->update([
                'status' => 'Delivered'
            ]);

            return redirect()->back()->with('confirm_success', 'Terima kasih! Pesanan Anda telah ditandai sebagai Diterima.');
        }

        return redirect()->back()->withErrors(['error' => 'Pesanan tidak dalam status pengiriman.']);
    }

    public function validateCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => ['required', 'string', 'max:50'],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ]);

        $couponCode = strtoupper(trim($request->coupon_code));
        $subtotal = (float) $request->subtotal;

        $coupon = Coupon::where('code', $couponCode)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Kode kupon tidak valid.'
            ]);
        }

        if (!$coupon->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon ini sedang tidak aktif.'
            ]);
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon ini sudah kadaluarsa.'
            ]);
        }

        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon ini sudah mencapai batas pemakaian.'
            ]);
        }

        if ($subtotal < (float) $coupon->minimum_subtotal) {
            return response()->json([
                'success' => false,
                'message' => 'Minimal belanja untuk kupon ini adalah Rp ' . number_format($coupon->minimum_subtotal, 0, ',', '.') . '.'
            ]);
        }

        $discount = $coupon->discountFor($subtotal);

        return response()->json([
            'success' => true,
            'message' => 'Kupon berhasil diterapkan.',
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'discount' => $discount,
        ]);
    }

    public function statusJson($uuid)
    {
        $order = Order::where('uuid', $uuid)->select(['id', 'uuid', 'status', 'courier', 'shipping_address', 'transaction_id'])->first();
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        $statusStr = (string) $order->status;
        $isPickupOrder = ($order->courier === 'pickup') || (strpos(strtolower($order->shipping_address ?? ''), 'ambil di toko') !== false);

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

        $statusOrder = [
            'Awaiting Payment'      => 0,
            'Awaiting Verification' => 0,
            'Paid'                  => 1,
            'Packing'               => 2,
            'Shipped'               => 3,
            'Delivered'             => 4,
        ];
        $currentIdx = $statusOrder[$statusStr] ?? 0;

        return response()->json([
            'uuid' => $order->uuid,
            'status' => $statusStr,
            'current_idx' => $currentIdx,
            'header_label' => $headerLabel,
            'header_title' => $headerTitle,
            'is_completed' => $statusStr === 'Delivered',
        ]);
    }
}
