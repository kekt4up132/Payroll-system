<?php

namespace App\Repository;

use App\Entity\Employee;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Employee>
 */
class EmployeeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Employee::class);
    }

    /**
     * Returns aggregated totals used on the payroll dashboard.
     *
     * @return array{employees:int, periods:int, accruals:int, retentions:int}
     */
    public function getDashboardStats(): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM employee) AS employees,
                (SELECT COUNT(*) FROM payment_period) AS periods,
                (SELECT COUNT(*) FROM accrual) AS accruals,
                (SELECT COUNT(*) FROM retention) AS retentions
SQL;

        return $conn->fetchAssociative($sql) ?: [
            'employees' => 0,
            'periods' => 0,
            'accruals' => 0,
            'retentions' => 0,
        ];
    }
}

