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
        $waybillId = $payload['courier_waybill_id'] ?? $payload['waybill_id'] ?? null;
        $biteshipStatus = strtolower($payload['status'] ?? $payload['order_status'] ?? '');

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

        // Simpan/update Biteship Order ID jika belum terisi
        if ($orderId && empty($order->biteship_order_id)) {
            $order->biteship_order_id = $orderId;
        }

        // 1. Update Nomor Resi jika dikirimkan oleh Biteship (order.waybill_id)
        if ($waybillId && $order->tracking_number !== $waybillId) {
            $order->tracking_number = $waybillId;
            if ($order->status === 'Processing' || $order->status === 'Awaiting Verification') {
                $order->status = 'Shipped';
            }
        }

        // 2. Pemetaan Status Biteship ke Status Order Toko Kopi 9
        if (!empty($biteshipStatus)) {
            switch ($biteshipStatus) {
                case 'allocated':
                case 'picking_up':
                case 'picked_up':
                case 'dropping_off':
                    if ($order->status !== 'Completed') {
                        $order->status = 'Shipped';
                    }
                    break;
                case 'delivered':
                    $order->status = 'Completed';
                    break;
                case 'cancelled':
                case 'rejected':
                    $order->status = 'Cancelled';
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
        $order->tracking_events = $events;
        $order->tracking_synced_at = now();

        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Webhook processed successfully.'
        ]);
    }
}
