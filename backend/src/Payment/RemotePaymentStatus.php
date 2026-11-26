<?php

namespace App\Payment;

final class RemotePaymentStatus
{
    public function __construct(
        public readonly string $paymentId,
        public readonly string $status,
        public readonly bool $paid,
        public readonly ?string $orderId = null,
    ) {
    }
}
