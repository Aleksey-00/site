<?php

namespace App\Controller;

use App\Entity\MarathonOrder;
use App\Payment\PaymentGateway;
use App\Repository\MarathonOrderRepository;
use App\Service\OrderFulfillmentService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WebhookController extends AbstractController
{
    public function __construct(
        private readonly PaymentGateway $payments,
        private readonly MarathonOrderRepository $orders,
        private readonly OrderFulfillmentService $fulfillment,
        private readonly LoggerInterface $logger,
    ) {
    }

    #[Route('/api/webhooks/yookassa', name: 'api_webhooks_yookassa', methods: ['POST'])]
    public function yookassa(Request $request): JsonResponse
    {
        try {
            $payload = $request->toArray();
        } catch (\JsonException|\Symfony\Component\HttpFoundation\Exception\JsonException) {
            return $this->json(['error' => 'invalid_json'], Response::HTTP_BAD_REQUEST);
        }

        try {
            $remote = $this->payments->parseNotification($payload);
        } catch (\Throwable $exception) {
            $this->logger->warning('Rejected YooKassa webhook', [
                'error' => $exception->getMessage(),
            ]);

            return $this->json(['error' => 'invalid_notification'], Response::HTTP_BAD_REQUEST);
        }

        $order = $this->orders->findOneByPaymentId($remote->paymentId);
        if (!$order instanceof MarathonOrder && $remote->orderId) {
            $order = $this->orders->find($remote->orderId);
        }

        if (!$order instanceof MarathonOrder) {
            $this->logger->warning('YooKassa webhook for unknown order', [
                'payment_id' => $remote->paymentId,
                'order_id' => $remote->orderId,
            ]);

            return $this->json(['ok' => true]);
        }

        if ($remote->paid) {
            $emailSent = $this->fulfillment->markPaid($order);
            if (!$emailSent) {
                return $this->json(['ok' => false, 'error' => 'email_pending'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } elseif (in_array($remote->status, ['canceled', 'cancelled'], true)) {
            $this->fulfillment->markCanceled($order);
        }

        return $this->json(['ok' => true]);
    }
}
