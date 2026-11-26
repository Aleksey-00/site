<?php

namespace App\Payment;

use App\Entity\MarathonOrder;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use YooKassa\Client;
use YooKassa\Model\Payment\Confirmation\ConfirmationRedirect;
use YooKassa\Model\Payment\PaymentInterface;

final class PaymentGateway
{
    public function __construct(
        #[Autowire('%env(PAYMENT_DRIVER)%')]
        private readonly string $driver,
        #[Autowire('%env(YOOKASSA_SHOP_ID)%')]
        private readonly string $shopId,
        #[Autowire('%env(YOOKASSA_SECRET_KEY)%')]
        private readonly string $secretKey,
        #[Autowire('%env(FRONTEND_URL)%')]
        private readonly string $frontendUrl,
        #[Autowire('%env(bool:YOOKASSA_SEND_RECEIPT)%')]
        private readonly bool $sendReceipt,
        #[Autowire('%env(int:YOOKASSA_VAT_CODE)%')]
        private readonly int $vatCode,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function isMock(): bool
    {
        return $this->driver === 'mock';
    }

    public function createPayment(MarathonOrder $order): PaymentSession
    {
        if ($this->isMock()) {
            return new PaymentSession(
                paymentId: 'mock_'.$order->getId(),
                confirmationUrl: rtrim($this->frontendUrl, '/').'/payment/mock/'.$order->getId(),
                mock: true,
            );
        }

        if ($this->shopId === '' || $this->secretKey === '') {
            throw new \RuntimeException('ЮKassa не настроена: укажи YOOKASSA_SHOP_ID и YOOKASSA_SECRET_KEY');
        }

        $payload = [
            'amount' => [
                'value' => $order->getAmount(),
                'currency' => $order->getCurrency(),
            ],
            'confirmation' => [
                'type' => 'redirect',
                'return_url' => rtrim($this->frontendUrl, '/').'/payment/success?order='.$order->getId(),
            ],
            'capture' => true,
            'description' => 'Марафон «Пробуждение сексуальности»',
            'metadata' => [
                'order_id' => $order->getId(),
            ],
        ];

        if ($this->sendReceipt) {
            $payload['receipt'] = [
                'customer' => [
                    'email' => $order->getEmail(),
                    'phone' => $order->getPhone(),
                ],
                'items' => [[
                    'description' => 'Марафон «Пробуждение сексуальности», 14 дней',
                    'quantity' => '1.00',
                    'amount' => [
                        'value' => $order->getAmount(),
                        'currency' => $order->getCurrency(),
                    ],
                    'vat_code' => $this->vatCode,
                    'payment_mode' => 'full_payment',
                    'payment_subject' => 'service',
                ]],
            ];
        }

        $client = $this->client();
        $payment = $client->createPayment($payload, $order->getId());
        $confirmation = $payment->getConfirmation();
        $confirmationUrl = $confirmation instanceof ConfirmationRedirect
            ? $confirmation->getConfirmationUrl()
            : null;

        if (!$confirmationUrl) {
            $this->logger->error('YooKassa payment created without confirmation URL', [
                'payment_id' => $payment->getId(),
                'order_id' => $order->getId(),
            ]);
            throw new \RuntimeException('Не удалось получить ссылку на оплату');
        }

        return new PaymentSession(
            paymentId: (string) $payment->getId(),
            confirmationUrl: $confirmationUrl,
        );
    }

    public function getPayment(string $paymentId): RemotePaymentStatus
    {
        if ($this->isMock()) {
            return new RemotePaymentStatus(
                paymentId: $paymentId,
                status: 'succeeded',
                paid: true,
                orderId: str_starts_with($paymentId, 'mock_') ? substr($paymentId, 5) : null,
            );
        }

        $payment = $this->client()->getPaymentInfo($paymentId);

        return $this->mapPayment($payment);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function parseNotification(array $payload): RemotePaymentStatus
    {
        $object = $payload['object'] ?? [];
        $paymentId = is_array($object) ? (string) ($object['id'] ?? '') : '';

        if ($paymentId === '') {
            throw new \InvalidArgumentException('В уведомлении нет идентификатора платежа');
        }

        // Always re-fetch from YooKassa in live mode so we never trust the webhook body alone.
        return $this->getPayment($paymentId);
    }

    private function mapPayment(PaymentInterface $payment): RemotePaymentStatus
    {
        $metadata = $payment->getMetadata()?->toArray() ?? [];
        $orderId = isset($metadata['order_id']) ? (string) $metadata['order_id'] : null;

        $status = (string) $payment->getStatus();

        return new RemotePaymentStatus(
            paymentId: (string) $payment->getId(),
            status: $status,
            paid: $payment->getPaid() === true || $status === 'succeeded',
            orderId: $orderId,
        );
    }

    private function client(): Client
    {
        $client = new Client();
        $client->setAuth($this->shopId, $this->secretKey);

        return $client;
    }
}
