<?php

namespace App\Repository;

use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use App\Entity\Retention;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Retention>
 */
class RetentionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Retention::class);
    }

    /**
     * @return Retention[]
     */
    public function findByEmployeeAndPeriod(Employee $employee, PaymentPeriod $period): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.employee = :employee')
            ->andWhere('r.period = :period')
            ->setParameter('employee', $employee)
            ->setParameter('period', $period)
            ->getQuery()
            ->getResult();
    }
}

