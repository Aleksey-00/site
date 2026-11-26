<?php

namespace App\Controller;

use App\Dto\CheckoutRequest;
use App\Entity\MarathonOrder;
use App\Exception\ContactNormalizationException;
use App\Payment\PaymentGateway;
use App\Repository\MarathonOrderRepository;
use App\Service\ContactNormalizer;
use App\Service\OrderFulfillmentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CheckoutController extends AbstractController
{
    public function __construct(
        private readonly ValidatorInterface $validator,
        private readonly ContactNormalizer $normalizer,
        private readonly EntityManagerInterface $entityManager,
        private readonly MarathonOrderRepository $orders,
        private readonly PaymentGateway $payments,
        private readonly OrderFulfillmentService $fulfillment,
        #[Autowire('%env(MARATHON_PRICE)%')]
        private readonly string $price,
    ) {
    }

    #[Route('/api/checkout', name: 'api_checkout', methods: ['POST'])]
    public function checkout(Request $request): JsonResponse
    {
        try {
            $payload = $this->readJson($request);
        } catch (\JsonException|\Symfony\Component\HttpFoundation\Exception\JsonException) {
            return $this->json([
                'error' => 'invalid_json',
                'message' => 'Отправь данные в формате JSON',
            ], Response::HTTP_BAD_REQUEST);
        }

        $dto = new CheckoutRequest(
            name: trim((string) ($payload['name'] ?? '')),
            email: trim((string) ($payload['email'] ?? '')),
            telegram: trim((string) ($payload['telegram'] ?? '')),
            phone: trim((string) ($payload['phone'] ?? '')),
            consentOffer: (bool) ($payload['consentOffer'] ?? false),
            consentPersonal: (bool) ($payload['consentPersonal'] ?? false),
            consentMailing: (bool) ($payload['consentMailing'] ?? false),
            consentReviews: (bool) ($payload['consentReviews'] ?? false),
            source: isset($payload['source']) ? mb_substr((string) $payload['source'], 0, 64) : null,
        );

        $violations = $this->validator->validate($dto);
        if (count($violations) > 0) {
            return $this->validationError($violations);
        }

        try {
            $name = $this->normalizer->normalizeName($dto->name);
            $email = $this->normalizer->normalizeEmail($dto->email);
            $telegram = $this->normalizer->normalizeTelegram($dto->telegram);
            $phone = $this->normalizer->normalizePhone($dto->phone);
        } catch (ContactNormalizationException $exception) {
            return $this->json([
                'error' => 'validation_failed',
                'fields' => [$exception->field => $exception->getMessage()],
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $order = new MarathonOrder(
            id: Uuid::v7()->toRfc4122(),
            name: $name,
            email: $email,
            telegram: $telegram,
            phone: $phone,
            amount: $this->price,
            source: $dto->source,
            consentOffer: $dto->consentOffer,
            consentPersonal: $dto->consentPersonal,
            consentMailing: $dto->consentMailing,
            consentReviews: $dto->consentReviews,
        );

        $this->entityManager->persist($order);
        $this->entityManager->flush();

        try {
            $session = $this->payments->createPayment($order);
            $order->setYookassaPaymentId($session->paymentId);
            $this->entityManager->flush();
        } catch (\Throwable $exception) {
            return $this->json([
                'error' => 'payment_unavailable',
                'message' => 'Сейчас не получается открыть оплату. Попробуй ещё раз через минуту.',
            ], Response::HTTP_BAD_GATEWAY);
        }

        return $this->json([
            'orderId' => $order->getId(),
            'confirmationUrl' => $session->confirmationUrl,
            'mock' => $session->mock,
        ], Response::HTTP_CREATED);
    }

    #[Route('/api/orders/{id}', name: 'api_order_show', methods: ['GET'])]
    public function show(string $id): JsonResponse
    {
        $order = $this->orders->find($id);
        if (!$order instanceof MarathonOrder) {
            throw new NotFoundHttpException('Заказ не найден');
        }

        return $this->json($order->toPublicArray());
    }

    #[Route('/api/checkout/mock/{id}/complete', name: 'api_checkout_mock_complete', methods: ['POST'])]
    public function completeMock(string $id): JsonResponse
    {
        if (!$this->payments->isMock()) {
            throw new AccessDeniedHttpException('Mock-оплата доступна только в тестовом режиме');
        }

        $order = $this->orders->find($id);
        if (!$order instanceof MarathonOrder) {
            throw new NotFoundHttpException('Заказ не найден');
        }

        $this->fulfillment->markPaid($order);

        return $this->json($order->toPublicArray());
    }

    /**
     * @return array<string, mixed>
     */
    private function readJson(Request $request): array
    {
        $data = $request->toArray();

        return is_array($data) ? $data : [];
    }

    private function validationError(ConstraintViolationListInterface $violations): JsonResponse
    {
        $fields = [];
        foreach ($violations as $violation) {
            $field = $violation->getPropertyPath();
            if (!isset($fields[$field])) {
                $fields[$field] = $violation->getMessage();
            }
        }

        return $this->json([
            'error' => 'validation_failed',
            'fields' => $fields,
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
