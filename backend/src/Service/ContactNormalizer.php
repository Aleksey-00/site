<?php

namespace App\Service;

use App\Exception\ContactNormalizationException;

final class ContactNormalizer
{
    public function normalizeName(string $name): string
    {
        $name = trim(preg_replace('/\s+/u', ' ', $name) ?? $name);

        return $name;
    }

    public function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }

    /**
     * @throws \InvalidArgumentException
     */
    public function normalizeTelegram(string $telegram): string
    {
        $value = trim($telegram);
        $value = preg_replace('#^https?://(t\.me|telegram\.me)/#i', '', $value) ?? $value;
        $value = ltrim($value, '@');
        $value = explode('?', $value)[0];
        $value = trim($value, '/');

        if (!preg_match('/^[A-Za-z0-9_]{5,32}$/', $value)) {
            throw new ContactNormalizationException('telegram', 'Укажи Telegram в формате @username');
        }

        return '@'.$value;
    }

    /**
     * @throws \InvalidArgumentException
     */
    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            throw new ContactNormalizationException('phone', 'Укажи телефон');
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7'.substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            $digits = '7'.$digits;
        }

        if (strlen($digits) < 11 || strlen($digits) > 15) {
            throw new ContactNormalizationException('phone', 'Введи телефон в формате +7XXXXXXXXXX');
        }

        return '+'.$digits;
    }
}
