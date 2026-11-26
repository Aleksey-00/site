<?php

namespace App\Entity;

use App\Enum\OrderStatus;
use App\Repository\MarathonOrderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MarathonOrderRepository::class)]
#[ORM\Table(name: 'marathon_orders')]
#[ORM\Index(name: 'idx_marathon_orders_email', columns: ['email'])]
#[ORM\UniqueConstraint(name: 'uniq_marathon_orders_payment', columns: ['yookassa_payment_id'])]
class MarathonOrder
{
    #[ORM\Id]
    #[ORM\Column(length: 36)]
    private string $id;

    #[ORM\Column(length: 120)]
    private string $name;

    #[ORM\Column(length: 180)]
    private string $email;

    #[ORM\Column(length: 64)]
    private string $telegram;

    #[ORM\Column(length: 20)]
    private string $phone;

    #[ORM\Column(length: 20, enumType: OrderStatus::class)]
    private OrderStatus $status = OrderStatus::Pending;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $yookassaPaymentId = null;

    #[ORM\Column(length: 16)]
    private string $amount;

    #[ORM\Column(length: 3)]
    private string $currency = 'RUB';

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $source = null;

    #[ORM\Column(options: ['default' => true])]
    private bool $consentOffer = true;

    #[ORM\Column(options: ['default' => true])]
    private bool $consentPersonal = true;

    #[ORM\Column(options: ['default' => false])]
    private bool $consentMailing = false;

    #[ORM\Column(options: ['default' => false])]
    private bool $consentReviews = false;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $paidAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $emailSentAt = null;

    public function __construct(
        string $id,
        string $name,
        string $email,
        string $telegram,
        string $phone,
        string $amount,
        string $currency = 'RUB',
        ?string $source = null,
        bool $consentOffer = true,
        bool $consentPersonal = true,
        bool $consentMailing = false,
        bool $consentReviews = false,
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->telegram = $telegram;
        $this->phone = $phone;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->source = $source;
        $this->consentOffer = $consentOffer;
        $this->consentPersonal = $consentPersonal;
        $this->consentMailing = $consentMailing;
        $this->consentReviews = $consentReviews;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getTelegram(): string
    {
        return $this->telegram;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function hasConsentOffer(): bool
    {
        return $this->consentOffer;
    }

    public function hasConsentPersonal(): bool
    {
        return $this->consentPersonal;
    }

    public function hasConsentMailing(): bool
    {
        return $this->consentMailing;
    }

    public function hasConsentReviews(): bool
    {
        return $this->consentReviews;
    }

    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    public function getYookassaPaymentId(): ?string
    {
        return $this->yookassaPaymentId;
    }

    public function setYookassaPaymentId(string $yookassaPaymentId): void
    {
        $this->yookassaPaymentId = $yookassaPaymentId;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getPaidAt(): ?\DateTimeImmutable
    {
        return $this->paidAt;
    }

    public function getEmailSentAt(): ?\DateTimeImmutable
    {
        return $this->emailSentAt;
    }

    public function isPaid(): bool
    {
        return $this->status === OrderStatus::Paid;
    }

    public function isEmailSent(): bool
    {
        return $this->emailSentAt !== null;
    }

    public function markPaid(?\DateTimeImmutable $paidAt = null): void
    {
        $this->status = OrderStatus::Paid;
        $this->paidAt = $paidAt ?? new \DateTimeImmutable();
    }

    public function markCanceled(): void
    {
        if ($this->status === OrderStatus::Paid) {
            return;
        }

        $this->status = OrderStatus::Canceled;
    }

    public function markEmailSent(?\DateTimeImmutable $sentAt = null): void
    {
        $this->emailSentAt = $sentAt ?? new \DateTimeImmutable();
    }

    public function clearEmailSent(): void
    {
        $this->emailSentAt = null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'paidAt' => $this->paidAt?->format(\DateTimeInterface::ATOM),
            'emailSent' => $this->isEmailSent(),
        ];
    }
}
