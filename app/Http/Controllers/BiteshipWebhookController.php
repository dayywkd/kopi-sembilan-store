<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BiteshipWebhookController extends Controller
{
    /**
     * Memproses callback/webhook resmi dari Biteship.
     * Event yang didukung: order.waybill_id, order.status, order.price
     */
    public function handle(Request $request)
    {
        $payload = $request->all();
        if (empty($payload)) {
            $rawContent = $request->getContent();
            if (!empty($rawContent)) {
                $payload = json_decode($rawContent, true) ?? [];
            }
        }

        Log::info('Biteship Webhook Received:', is_array($payload) ? $payload : []);

        // Jika request benar-benar kosong (tes ping tanpa body dari Biteship)
        if (empty($payload)) {
            return response()->json([
                'success' => true,
                'message' => 'OK'
            ], 200);
        }

        $event = $payload['event'] ?? $payload['event_type'] ?? null;
        $orderId = $payload['order_id'] ?? $payload['id'] ?? null;
        $referenceId = $payload['reference_id'] ?? $payload['order_reference_id'] ?? null;
        
        // Ekstraksi Waybill ID / Resi dari berbagai kemungkinan struktur JSON Biteship (termasuk nested courier object)
        $waybillId = $payload['courier_waybill_id']
            ?? $payload['waybill_id']
            ?? ($payload['courier']['waybill_id'] ?? null)
            ?? ($payload['courier']['tracking_id'] ?? null)
            ?? ($payload['tracking_id'] ?? null)
            ?? ($payload['courier_tracking_id'] ?? null);

        $biteshipStatus = strtolower($payload['status'] ?? $payload['order_status'] ?? ($payload['courier']['status'] ?? ''));

        // Cari order berdasarkan transaction_id atau Biteship order ID
        $order = null;
        if ($referenceId) {
            $order = Order::where('transaction_id', strtoupper($referenceId))->first();
        }
        if (!$order && $orderId) {
            $order = Order::where('biteship_order_id', $orderId)->first();
        }

        if (!$order) {
            Log::warning('Biteship Webhook: Order tidak ditemukan.', ['reference_id' => $referenceId, 'order_id' => $orderId]);
            return response()->json([
                'success' => true,
                'message' => 'Order not found, ignored.'
            ]);
        }

        // 1. Update Nomor Resi jika dikirimkan oleh Biteship
        // CATATAN: di sini kita simpan ke array $updates dulu, lalu panggil updateQuietly()
        // agar bypass state machine (webhook adalah sumber terpercaya dari Biteship).
        $updates = [];

        if ($orderId && empty($order->biteship_order_id)) {
            $updates['biteship_order_id'] = $orderId;
        }

        if ($waybillId && $order->tracking_number !== $waybillId) {
            $updates['tracking_number'] = $waybillId;
            if (in_array((string) $order->status, ['Awaiting Payment', 'Awaiting Verification', 'Paid', 'Packing'])) {
                $updates['status'] = 'Shipped';
            }
        }

        // 2. Pemetaan Status Biteship ke Status Order Toko Kopi 9 (Harus sesuai Enum DB: Shipped, Delivered, Cancelled)
        // Webhook dari Biteship adalah sumber terpercaya, sehingga diizinkan bypass aturan transisi state machine.
        if (!empty($biteshipStatus)) {
            $currentStatus = (string) $order->status;
            switch ($biteshipStatus) {
                case 'allocated':
                case 'picking_up':
                case 'picked_up':
                case 'dropping_off':
                    if ($currentStatus !== 'Delivered') {
                        $updates['status'] = 'Shipped';
                    }
                    break;
                case 'delivered':
                    $updates['status'] = 'Delivered';
                    break;
                case 'cancelled':
                case 'rejected':
                case 'courier_not_found':
                    $updates['status'] = 'Cancelled';
                    break;
            }
        }

        // 3. Rekam Riwayat Tracking Event
        $events = $order->tracking_events ?? [];
        $events[] = [
            'event' => $event,
            'status' => $biteshipStatus,
            'waybill_id' => $waybillId,
            'note' => $payload['note'] ?? $payload['description'] ?? 'Status updated via Biteship Webhook',
            'timestamp' => now()->toIso8601String()
        ];
        $updates['tracking_events'] = $events;
        $updates['tracking_synced_at'] = now();

        // Simpan semua update sekaligus menggunakan updateQuietly untuk bypass HasStates observer
        // dan langsung menulis ke DB tanpa melalui validasi transisi state machine.
        $order->updateQuietly($updates);

        return response()->json([
            'success' => true,
            'message' => 'Webhook processed successfully.'
        ]);
    }
}
