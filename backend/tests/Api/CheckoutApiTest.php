<?php

namespace App\Tests\Api;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CheckoutApiTest extends WebTestCase
{
    protected function setUp(): void
    {
        $client = static::createClient();
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $metadata = $entityManager->getMetadataFactory()->getAllMetadata();
        $schemaTool = new SchemaTool($entityManager);
        $schemaTool->dropSchema($metadata);
        $schemaTool->createSchema($metadata);
        $client->getKernel()->shutdown();
        static::ensureKernelShutdown();
    }

    public function testHealth(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/health');

        self::assertResponseIsSuccessful();
        $this->assertSame(['ok' => true], json_decode($client->getResponse()->getContent() ?: '', true));
    }

    public function testCheckoutRequiresContactsAndConsent(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/api/checkout',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode(['name' => 'Анна'], JSON_THROW_ON_ERROR),
        );

        self::assertResponseStatusCodeSame(422);
        $payload = json_decode($client->getResponse()->getContent() ?: '', true);
        $this->assertSame('validation_failed', $payload['error']);
        $this->assertArrayHasKey('email', $payload['fields']);
        $this->assertArrayHasKey('telegram', $payload['fields']);
        $this->assertArrayHasKey('phone', $payload['fields']);
        $this->assertArrayHasKey('consentOffer', $payload['fields']);
        $this->assertArrayHasKey('consentPersonal', $payload['fields']);
    }

    public function testMockCheckoutSendsAccessEmailAfterPayment(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/api/checkout',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode([
                'name' => 'Анна Иванова',
                'email' => 'anna@example.com',
                'telegram' => '@anna_awake',
                'phone' => '8 900 123-45-67',
                'consentOffer' => true,
                'consentPersonal' => true,
                'consentMailing' => true,
                'consentReviews' => false,
                'source' => 'hero',
            ], JSON_THROW_ON_ERROR),
        );

        self::assertResponseStatusCodeSame(201);
        $created = json_decode($client->getResponse()->getContent() ?: '', true);
        $this->assertNotEmpty($created['orderId']);
        $this->assertTrue($created['mock']);
        $this->assertStringContainsString('/payment/mock/', (string) $created['confirmationUrl']);

        $client->request('POST', '/api/checkout/mock/'.$created['orderId'].'/complete');
        self::assertResponseIsSuccessful();

        $this->assertEmailCount(1);
        $email = $this->getMailerMessage();
        $this->assertNotNull($email);
        $this->assertEmailAddressContains($email, 'to', 'anna@example.com');
        $this->assertEmailHtmlBodyContains($email, 'https://t.me/+test_chat');

        $client->request('GET', '/api/orders/'.$created['orderId']);
        $order = json_decode($client->getResponse()->getContent() ?: '', true);
        $this->assertSame('paid', $order['status']);
        $this->assertTrue($order['emailSent']);
        $this->assertArrayNotHasKey('email', $order);
        $this->assertArrayNotHasKey('name', $order);
    }

    public function testWebhookMarksOrderPaid(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/api/checkout',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode([
                'name' => 'Мария',
                'email' => 'maria@example.com',
                'telegram' => 'maria_force',
                'phone' => '+79001112233',
                'consentOffer' => true,
                'consentPersonal' => true,
            ], JSON_THROW_ON_ERROR),
        );

        $created = json_decode($client->getResponse()->getContent() ?: '', true);

        $client->request(
            'POST',
            '/api/webhooks/yookassa',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode([
                'event' => 'payment.succeeded',
                'object' => [
                    'id' => 'mock_'.$created['orderId'],
                    'status' => 'succeeded',
                    'paid' => true,
                    'metadata' => ['order_id' => $created['orderId']],
                ],
            ], JSON_THROW_ON_ERROR),
        );

        self::assertResponseIsSuccessful();
        $this->assertEmailCount(1);

        $client->request('GET', '/api/orders/'.$created['orderId']);
        $order = json_decode($client->getResponse()->getContent() ?: '', true);
        $this->assertSame('paid', $order['status']);
    }
}
