<?php

namespace App\Repository;

use App\Entity\TaxRule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TaxRule>
 */
class TaxRuleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TaxRule::class);
    }

    public function findActiveForDate(\DateTimeImmutable $date): ?TaxRule
    {
        return $this->createQueryBuilder('rule')
            ->andWhere('rule.effectiveFrom <= :date')
            ->andWhere('rule.effectiveTo IS NULL OR rule.effectiveTo >= :date')
            ->setParameter('date', $date)
            ->orderBy('rule.effectiveFrom', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}

