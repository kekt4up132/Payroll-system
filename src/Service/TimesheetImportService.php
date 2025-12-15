<?php

namespace App\Service;

use App\Entity\Accrual;
use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use App\Repository\EmployeeRepository;
use Doctrine\ORM\EntityManagerInterface;

class TimesheetImportService
{
    public function __construct(
        private readonly EmployeeRepository $employeeRepository,
        private readonly EntityManagerInterface $em
    ) {
    }

    /**
     * Import CSV file with columns: iin,hours,rate,type.
     */
    public function import(string $path, PaymentPeriod $period): int
    {
        if (!is_file($path)) {
            throw new \InvalidArgumentException('Timesheet file not found.');
        }

        $handle = fopen($path, 'rb');
        if (false === $handle) {
            throw new \RuntimeException('Unable to open timesheet file.');
        }

        $count = 0;
        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            [$iin, $hours, $rate, $type] = $row;
            $employee = $this->employeeRepository->findOneBy(['iin' => $iin]);
            if (!$employee) {
                continue;
            }

            $amount = number_format((float) $hours * (float) $rate, 2, '.', '');

            $accrual = (new Accrual())
                ->setEmployee($employee)
                ->setPeriod($period)
                ->setType($type ?: 'timesheet')
                ->setAmount($amount);

            $this->em->persist($accrual);
            ++$count;
        }

        fclose($handle);
        $this->em->flush();

        return $count;
    }
}

