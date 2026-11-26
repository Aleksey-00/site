<?php

namespace App\Service;

use App\Entity\MarathonOrder;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Twig\Environment;

final class OrderMailer
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly Environment $twig,
        private readonly LoggerInterface $logger,
        #[Autowire('%env(MAILER_FROM)%')]
        private readonly string $from,
        #[Autowire('%env(MARATHON_CHAT_URL)%')]
        private readonly string $chatUrl,
        #[Autowire('%env(FRONTEND_URL)%')]
        private readonly string $frontendUrl,
    ) {
    }

    public function sendAccess(MarathonOrder $order): void
    {
        $html = $this->twig->render('emails/marathon_access.html.twig', [
            'order' => $order,
            'chatUrl' => $this->chatUrl,
            'siteUrl' => rtrim($this->frontendUrl, '/'),
        ]);
        $text = $this->twig->render('emails/marathon_access.txt.twig', [
            'order' => $order,
            'chatUrl' => $this->chatUrl,
            'siteUrl' => rtrim($this->frontendUrl, '/'),
        ]);

        $email = (new Email())
            ->from(Address::create($this->from))
            ->to(new Address($order->getEmail(), $order->getName()))
            ->subject('Марафон «Пробуждение»: ссылка в чат')
            ->html($html)
            ->text($text);

        $this->mailer->send($email);

        $this->logger->info('Marathon access email sent', [
            'order_id' => $order->getId(),
            'email' => $order->getEmail(),
        ]);
    }
}
