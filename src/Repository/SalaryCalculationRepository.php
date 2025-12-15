<?php

namespace App\Repository;

use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use App\Entity\SalaryCalculation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SalaryCalculation>
 */
class SalaryCalculationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SalaryCalculation::class);
    }

    public function findOneByEmployeeAndPeriod(Employee $employee, PaymentPeriod $period): ?SalaryCalculation
    {
        return $this->createQueryBuilder('sc')
            ->andWhere('sc.employee = :employee')
            ->andWhere('sc.period = :period')
            ->setParameter('employee', $employee)
            ->setParameter('period', $period)
            ->getQuery()
            ->getOneOrNullResult();
    }
}

