<?php

namespace App\Tests\Service;

use App\Service\ContactNormalizer;
use PHPUnit\Framework\TestCase;

final class ContactNormalizerTest extends TestCase
{
    private ContactNormalizer $normalizer;

    protected function setUp(): void
    {
        $this->normalizer = new ContactNormalizer();
    }

    public function testNormalizeTelegramFromLink(): void
    {
        $this->assertSame('@awakening_coach', $this->normalizer->normalizeTelegram('https://t.me/awakening_coach'));
        $this->assertSame('@awakening_coach', $this->normalizer->normalizeTelegram('@awakening_coach'));
        $this->assertSame('@awakening_coach', $this->normalizer->normalizeTelegram('awakening_coach'));
    }

    public function testNormalizePhoneFromRussianFormats(): void
    {
        $this->assertSame('+79001234567', $this->normalizer->normalizePhone('8 (900) 123-45-67'));
        $this->assertSame('+79001234567', $this->normalizer->normalizePhone('9001234567'));
        $this->assertSame('+79001234567', $this->normalizer->normalizePhone('+7 900 123-45-67'));
    }

    public function testRejectInvalidTelegram(): void
    {
        $this->expectException(\App\Exception\ContactNormalizationException::class);
        $this->normalizer->normalizeTelegram('ab');
    }
}
