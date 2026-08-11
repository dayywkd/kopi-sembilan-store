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
            // Awaiting Payment
            ->allowTransition(AwaitingPayment::class, AwaitingVerification::class)
            ->allowTransition(AwaitingPayment::class, Paid::class)
            ->allowTransition(AwaitingPayment::class, Packing::class)
            ->allowTransition(AwaitingPayment::class, Shipped::class)
            ->allowTransition(AwaitingPayment::class, Delivered::class)
            ->allowTransition(AwaitingPayment::class, Cancelled::class)

            // Awaiting Verification
            ->allowTransition(AwaitingVerification::class, AwaitingPayment::class)
            ->allowTransition(AwaitingVerification::class, Paid::class)
            ->allowTransition(AwaitingVerification::class, Packing::class)
            ->allowTransition(AwaitingVerification::class, Shipped::class)
            ->allowTransition(AwaitingVerification::class, Delivered::class)
            ->allowTransition(AwaitingVerification::class, Cancelled::class)

            // Paid
            ->allowTransition(Paid::class, AwaitingPayment::class)
            ->allowTransition(Paid::class, AwaitingVerification::class)
            ->allowTransition(Paid::class, Packing::class)
            ->allowTransition(Paid::class, Shipped::class)
            ->allowTransition(Paid::class, Delivered::class)
            ->allowTransition(Paid::class, Cancelled::class)

            // Packing
            ->allowTransition(Packing::class, AwaitingPayment::class)
            ->allowTransition(Packing::class, AwaitingVerification::class)
            ->allowTransition(Packing::class, Paid::class)
            ->allowTransition(Packing::class, Shipped::class)
            ->allowTransition(Packing::class, Delivered::class)
            ->allowTransition(Packing::class, Cancelled::class)

            // Shipped
            ->allowTransition(Shipped::class, AwaitingPayment::class)
            ->allowTransition(Shipped::class, AwaitingVerification::class)
            ->allowTransition(Shipped::class, Paid::class)
            ->allowTransition(Shipped::class, Packing::class)
            ->allowTransition(Shipped::class, Delivered::class)
            ->allowTransition(Shipped::class, Cancelled::class)

            // Delivered
            ->allowTransition(Delivered::class, Shipped::class)
            ->allowTransition(Delivered::class, Cancelled::class);
    }
}
