<?php

namespace App\Repository;

use App\Entity\MarathonOrder;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MarathonOrder>
 */
class MarathonOrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MarathonOrder::class);
    }

    public function findOneByPaymentId(string $paymentId): ?MarathonOrder
    {
        return $this->findOneBy(['yookassaPaymentId' => $paymentId]);
    }
}
