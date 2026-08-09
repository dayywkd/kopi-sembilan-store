<?php

namespace Tests\Unit;

use App\Mail\OrderCreated;
use App\Mail\OrderStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use PHPUnit\Framework\TestCase;

class MailableQueueTest extends TestCase
{
    public function test_order_created_mailable_implements_should_queue(): void
    {
        $this->assertTrue(
            is_subclass_of(OrderCreated::class, ShouldQueue::class),
            'OrderCreated mailable must implement ShouldQueue interface.'
        );
    }

    public function test_order_status_changed_mailable_implements_should_queue(): void
    {
        $this->assertTrue(
            is_subclass_of(OrderStatusChanged::class, ShouldQueue::class),
            'OrderStatusChanged mailable must implement ShouldQueue interface.'
        );
    }
}
