<?php

namespace App\Service;

use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use App\Entity\SalaryCalculation;
use App\Repository\AccrualRepository;
use App\Repository\RetentionRepository;
use App\Repository\SalaryCalculationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class PayrollCalculationService
{
    public function __construct(
        private readonly AccrualRepository $accrualRepository,
        private readonly RetentionRepository $retentionRepository,
        private readonly SalaryCalculationRepository $calculationRepository,
        private readonly TaxTableCacheService $taxTableCache,
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface $logger
    ) {
    }

    public function recalculate(SalaryCalculation $calculation): void
    {
        $employee = $calculation->getEmployee();
        $period = $calculation->getPeriod();
        $gross = $this->sumAccruals($employee, $period);
        $deductions = $this->sumRetentions($employee, $period);
        $tax = $this->taxTableCache->calculateTax($gross, $period->getEndDate());
        $processing = number_format(((float) $gross) * 0.005, 2, '.', '');
        $net = number_format((float) $gross - (float) $tax - (float) $deductions - (float) $processing, 2, '.', '');

        $calculation
            ->setGrossAmount($gross)
            ->setTaxAmount($tax)
            ->setDeductionAmount($deductions)
            ->setProcessingAmount($processing)
            ->setNetAmount($net)
            ->setCalculatedAt(new \DateTimeImmutable())
            ->setDetails([
                'brackets' => $this->taxTableCache->getBracketsForDate($period->getEndDate()),
            ]);

        $this->logger->info('Salary recalculated', [
            'employee' => $employee->getId(),
            'period' => $period->getId(),
            'gross' => $gross,
            'net' => $net,
        ]);
    }

    /**
     * Generates or updates salary calculations for all employees in the period.
     *
     * @return array<int, SalaryCalculation>
     */
    public function runForPeriod(PaymentPeriod $period, iterable $employees): array
    {
        $results = [];
        foreach ($employees as $employee) {
            $calculation = $this->calculationRepository->findOneByEmployeeAndPeriod($employee, $period) ?? (new SalaryCalculation())
                ->setEmployee($employee)
                ->setPeriod($period);

            $this->recalculate($calculation);
            $this->em->persist($calculation);
            $results[] = $calculation;
        }

        $this->em->flush();

        return $results;
    }

    private function sumAccruals(Employee $employee, PaymentPeriod $period): string
    {
        $amount = array_reduce(
            $this->accrualRepository->findByEmployeeAndPeriod($employee, $period),
            static fn (float $carry, $a) => $carry + (float) $a->getAmount(),
            0.0
        );

        return number_format($amount, 2, '.', '');
    }

    private function sumRetentions(Employee $employee, PaymentPeriod $period): string
    {
        $amount = array_reduce(
            $this->retentionRepository->findByEmployeeAndPeriod($employee, $period),
            static fn (float $carry, $r) => $carry + (float) $r->getAmount(),
            0.0
        );

        return number_format($amount, 2, '.', '');
    }
}

