<?php

namespace App\States\Order;

use Spatie\ModelStates\State;
use Spatie\ModelStates\StateConfig;

abstract class OrderStatus extends State
{
    public static function config(): StateConfig
    {
        return parent::config()
            ->default(AwaitingPayment::class)
            ->ignoreSameState()
            // Awaiting Payment -> Awaiting Verification, Paid, Cancelled
            ->allowTransition(AwaitingPayment::class, AwaitingVerification::class)
            ->allowTransition(AwaitingPayment::class, Paid::class)
            ->allowTransition(AwaitingPayment::class, Cancelled::class)

            // Awaiting Verification -> Paid, Cancelled
            ->allowTransition(AwaitingVerification::class, Paid::class)
            ->allowTransition(AwaitingVerification::class, Cancelled::class)

            // Paid -> Packing, Shipped, Cancelled
            ->allowTransition(Paid::class, Packing::class)
            ->allowTransition(Paid::class, Shipped::class)
            ->allowTransition(Paid::class, Cancelled::class)

            // Packing -> Shipped, Cancelled
            ->allowTransition(Packing::class, Shipped::class)
            ->allowTransition(Packing::class, Cancelled::class)

            // Shipped -> Delivered, Cancelled
            ->allowTransition(Shipped::class, Delivered::class)
            ->allowTransition(Shipped::class, Cancelled::class);
    }
}
