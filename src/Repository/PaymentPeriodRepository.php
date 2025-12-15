<?php

namespace App\Repository;

use App\Entity\PaymentPeriod;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PaymentPeriod>
 */
class PaymentPeriodRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentPeriod::class);
    }

    /**
     * @return PaymentPeriod[]
     */
    public function findPeriodsNeedingAttention(): array
    {
        return $this->createQueryBuilder('period')
            ->andWhere('period.status != :implemented')
            ->setParameter('implemented', PaymentPeriod::STATUS_IMPLEMENTED)
            ->orderBy('period.startDate', 'DESC')
            ->getQuery()
            ->getResult();
    }
}

