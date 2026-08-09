<?php

namespace Tests\Feature;

use App\Models\Order;
use App\States\Order\AwaitingPayment;
use App\States\Order\AwaitingVerification;
use App\States\Order\Cancelled;
use App\States\Order\Delivered;
use App\States\Order\Packing;
use App\States\Order\Paid;
use App\States\Order\Shipped;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\ModelStates\Exceptions\TransitionNotFound;
use Tests\TestCase;

class OrderStatusStateMachineTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'transaction_id' => 'KS9-' . fake()->unique()->numerify('######'),
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'shipping_address' => 'Jl. Kopi No. 9',
            'city' => 'Tuban',
            'postal_code' => '62311',
            'payment_method' => 'Bank Transfer',
            'subtotal' => 100000,
            'shipping_cost' => 10000,
            'total_paid' => 110000,
            'status' => 'Awaiting Payment',
        ], $overrides));
    }

    public function test_order_can_progress_through_full_valid_state_machine_lifecycle(): void
    {
        $order = $this->createOrder(['status' => 'Awaiting Payment']);
        $this->assertSame('Awaiting Payment', (string) $order->status);

        $order->status->transitionTo(AwaitingVerification::class);
        $order->refresh();
        $this->assertSame('Awaiting Verification', (string) $order->status);

        $order->status->transitionTo(Paid::class);
        $order->refresh();
        $this->assertSame('Paid', (string) $order->status);

        $order->status->transitionTo(Packing::class);
        $order->refresh();
        $this->assertSame('Packing', (string) $order->status);

        $order->status->transitionTo(Shipped::class);
        $order->refresh();
        $this->assertSame('Shipped', (string) $order->status);

        $order->status->transitionTo(Delivered::class);
        $order->refresh();
        $this->assertSame('Delivered', (string) $order->status);
    }

    public function test_order_can_be_cancelled_from_allowed_states(): void
    {
        $states = [
            'Awaiting Payment',
            'Awaiting Verification',
            'Paid',
            'Packing',
            'Shipped',
        ];

        foreach ($states as $initialState) {
            $order = $this->createOrder(['status' => $initialState]);
            $order->status->transitionTo(Cancelled::class);
            $order->refresh();
            $this->assertSame('Cancelled', (string) $order->status);
        }
    }

    public function test_invalid_state_jump_from_awaiting_payment_to_shipped_throws_transition_not_found(): void
    {
        $this->expectException(TransitionNotFound::class);

        $order = $this->createOrder(['status' => 'Awaiting Payment']);
        $order->status->transitionTo(Shipped::class);
    }

    public function test_invalid_state_jump_from_awaiting_payment_to_delivered_throws_transition_not_found(): void
    {
        $this->expectException(TransitionNotFound::class);

        $order = $this->createOrder(['status' => 'Awaiting Payment']);
        $order->status->transitionTo(Delivered::class);
    }

    public function test_invalid_state_jump_from_awaiting_verification_to_delivered_throws_transition_not_found(): void
    {
        $this->expectException(TransitionNotFound::class);

        $order = $this->createOrder(['status' => 'Awaiting Verification']);
        $order->status->transitionTo(Delivered::class);
    }

    public function test_terminal_delivered_state_cannot_transition_to_paid(): void
    {
        $this->expectException(TransitionNotFound::class);

        $order = $this->createOrder(['status' => 'Delivered']);
        $order->status->transitionTo(Paid::class);
    }

    public function test_terminal_cancelled_state_cannot_transition_to_awaiting_payment(): void
    {
        $this->expectException(TransitionNotFound::class);

        $order = $this->createOrder(['status' => 'Cancelled']);
        $order->status->transitionTo(AwaitingPayment::class);
    }
}
