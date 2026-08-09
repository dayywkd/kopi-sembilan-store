<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BiteshipWebhookIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'transaction_id' => 'KS9-' . fake()->unique()->numerify('######'),
            'first_name' => 'Maya',
            'last_name' => 'Sari',
            'email' => 'maya@example.com',
            'phone' => '081288990011',
            'shipping_address' => 'Jl. Sudirman No. 12',
            'city' => 'Tuban',
            'postal_code' => '62311',
            'payment_method' => 'Bank Transfer',
            'subtotal' => 150000,
            'shipping_cost' => 12000,
            'total_paid' => 162000,
            'status' => 'Awaiting Payment',
        ], $overrides));
    }

    public function test_biteship_webhook_updates_status_to_shipped_for_in_transit_statuses(): void
    {
        $order = $this->createOrder([
            'transaction_id' => 'KS9-111111',
            'status' => 'Paid',
        ]);

        $response = $this->postJson(route('biteship.webhook'), [
            'reference_id' => 'KS9-111111',
            'status' => 'picking_up',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'message' => 'Webhook processed successfully.',
        ]);

        $this->assertSame('Shipped', (string) $order->fresh()->status);
    }

    public function test_biteship_webhook_updates_status_to_delivered_when_courier_status_is_delivered(): void
    {
        $order = $this->createOrder([
            'transaction_id' => 'KS9-222222',
            'status' => 'Shipped',
        ]);

        $response = $this->postJson(route('biteship.webhook'), [
            'reference_id' => 'KS9-222222',
            'status' => 'delivered',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'message' => 'Webhook processed successfully.',
        ]);

        $this->assertSame('Delivered', (string) $order->fresh()->status);
    }

    public function test_biteship_webhook_updates_status_to_cancelled_for_cancelled_or_rejected_statuses(): void
    {
        $order = $this->createOrder([
            'transaction_id' => 'KS9-333333',
            'status' => 'Paid',
        ]);

        $response = $this->postJson(route('biteship.webhook'), [
            'reference_id' => 'KS9-333333',
            'status' => 'cancelled',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'message' => 'Webhook processed successfully.',
        ]);

        $this->assertSame('Cancelled', (string) $order->fresh()->status);
    }

    public function test_biteship_webhook_uses_update_quietly_to_bypass_state_machine_transition_restrictions(): void
    {
        // Direct transition from Awaiting Payment to Delivered is invalid in state machine config.
        $order = $this->createOrder([
            'transaction_id' => 'KS9-444444',
            'status' => 'Awaiting Payment',
        ]);

        $response = $this->postJson(route('biteship.webhook'), [
            'reference_id' => 'KS9-444444',
            'status' => 'delivered',
        ]);

        $response->assertOk();
        $this->assertSame('Delivered', (string) $order->fresh()->status);
    }

    public function test_biteship_webhook_updates_tracking_number_and_tracking_events_log(): void
    {
        $order = $this->createOrder([
            'transaction_id' => 'KS9-555555',
            'status' => 'Paid',
        ]);

        $response = $this->postJson(route('biteship.webhook'), [
            'reference_id' => 'KS9-555555',
            'courier_waybill_id' => 'RESI987654321',
            'status' => 'allocated',
        ]);

        $response->assertOk();

        $freshOrder = $order->fresh();
        $this->assertSame('RESI987654321', $freshOrder->tracking_number);
        $this->assertSame('Shipped', (string) $freshOrder->status);
        $this->assertIsArray($freshOrder->tracking_events);
        $this->assertNotEmpty($freshOrder->tracking_events);
        $this->assertSame('allocated', $freshOrder->tracking_events[0]['status']);
    }

    public function test_biteship_webhook_returns_idempotent_ok_for_empty_payloads(): void
    {
        $response = $this->postJson(route('biteship.webhook'), []);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'message' => 'OK',
        ]);
    }

    public function test_biteship_webhook_returns_idempotent_response_for_unrecognized_order_id(): void
    {
        $response = $this->postJson(route('biteship.webhook'), [
            'reference_id' => 'KS9-NONEXISTENT',
            'status' => 'delivered',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'message' => 'Order not found, ignored.',
        ]);
    }
}
