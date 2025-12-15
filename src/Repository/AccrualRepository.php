<?php

namespace App\Repository;

use App\Entity\Accrual;
use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class AccrualRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Accrual::class);
    }

    public function findByEmployeeAndPeriod(Employee $employee, PaymentPeriod $period): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.employee = :employee')
            ->andWhere('a.period = :period')
            ->setParameter('employee', $employee)
            ->setParameter('period', $period)
            ->getQuery()
            ->getResult();
    }
}

