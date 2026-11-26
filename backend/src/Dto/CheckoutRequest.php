<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class CheckoutRequest
{
    public function __construct(
        #[Assert\NotBlank(message: 'Укажи имя')]
        #[Assert\Length(min: 2, max: 120, minMessage: 'Имя слишком короткое', maxMessage: 'Имя слишком длинное')]
        public readonly string $name,

        #[Assert\NotBlank(message: 'Укажи email')]
        #[Assert\Email(message: 'Введи корректный email')]
        #[Assert\Length(max: 180)]
        public readonly string $email,

        #[Assert\NotBlank(message: 'Укажи Telegram')]
        #[Assert\Length(min: 3, max: 128, minMessage: 'Telegram слишком короткий', maxMessage: 'Telegram слишком длинный')]
        public readonly string $telegram,

        #[Assert\NotBlank(message: 'Укажи телефон')]
        #[Assert\Length(min: 10, max: 32, minMessage: 'Телефон слишком короткий', maxMessage: 'Телефон слишком длинный')]
        public readonly string $phone,

        #[Assert\IsTrue(message: 'Нужно принять оферту')]
        public readonly bool $consentOffer = false,

        #[Assert\IsTrue(message: 'Нужно согласие на обработку персональных данных')]
        public readonly bool $consentPersonal = false,

        public readonly bool $consentMailing = false,

        public readonly bool $consentReviews = false,

        #[Assert\Length(max: 64)]
        public readonly ?string $source = null,
    ) {
    }
}
