<?php

namespace App\Repository;

use App\Entity\Adjustment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Adjustment>
 */
class AdjustmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Adjustment::class);
    }

    /**
     * @return Adjustment[]
     */
    public function findRecent(int $limit = 20): array
    {
        return $this->createQueryBuilder('adj')
            ->orderBy('adj.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}

