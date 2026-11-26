<?php

namespace App\Payment;

final class PaymentSession
{
    public function __construct(
        public readonly string $paymentId,
        public readonly string $confirmationUrl,
        public readonly bool $mock = false,
    ) {
    }
}
