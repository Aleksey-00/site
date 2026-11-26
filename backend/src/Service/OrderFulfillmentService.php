<?php

namespace App\Service;

use App\Entity\MarathonOrder;
use App\Repository\MarathonOrderRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

final class OrderFulfillmentService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MarathonOrderRepository $orders,
        private readonly OrderMailer $orderMailer,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function markPaid(MarathonOrder $order): bool
    {
        $this->entityManager->wrapInTransaction(function () use ($order): void {
            $locked = $this->orders->find($order->getId(), LockMode::PESSIMISTIC_WRITE);
            if (!$locked instanceof MarathonOrder) {
                return;
            }

            if (!$locked->isPaid()) {
                $locked->markPaid();
                $this->entityManager->flush();
            }

            if (!$order->isPaid()) {
                $order->markPaid($locked->getPaidAt());
            }
        });

        return $this->sendAccessEmail($order);
    }

    public function markCanceled(MarathonOrder $order): void
    {
        $this->entityManager->wrapInTransaction(function () use ($order): void {
            $locked = $this->orders->find($order->getId(), LockMode::PESSIMISTIC_WRITE);
            if (!$locked instanceof MarathonOrder) {
                return;
            }

            $locked->markCanceled();
            $this->entityManager->flush();
            if (!$order->isPaid()) {
                $order->markCanceled();
            }
        });
    }

    public function sendAccessEmail(MarathonOrder $order): bool
    {
        $sent = false;

        try {
            $this->entityManager->wrapInTransaction(function () use ($order, &$sent): void {
                $locked = $this->orders->find($order->getId(), LockMode::PESSIMISTIC_WRITE);
                if (!$locked instanceof MarathonOrder || !$locked->isPaid()) {
                    return;
                }

                if ($locked->isEmailSent()) {
                    $order->markEmailSent($locked->getEmailSentAt());
                    $sent = true;

                    return;
                }

                $this->orderMailer->sendAccess($locked);
                $locked->markEmailSent();
                $this->entityManager->flush();
                $order->markEmailSent($locked->getEmailSentAt());
                $sent = true;
            });
        } catch (\Throwable $exception) {
            $this->logger->error('Failed to send marathon access email', [
                'order_id' => $order->getId(),
                'error' => $exception->getMessage(),
            ]);

            return false;
        }

        return $sent;
    }
}
