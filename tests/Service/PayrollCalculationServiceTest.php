<?php

namespace App\Tests\Service;

use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use App\Entity\SalaryCalculation;
use App\Repository\AccrualRepository;
use App\Repository\RetentionRepository;
use App\Repository\SalaryCalculationRepository;
use App\Service\PayrollCalculationService;
use App\Service\TaxTableCacheService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class PayrollCalculationServiceTest extends TestCase
{
    public function testRecalculateUsesProgressiveTax(): void
    {
        $employee = (new Employee())
            ->setFullName('Test User')
            ->setIin('123456789012')
            ->setBankAccount('KZ000000000')
            ->setEmploymentType('staff');

        $period = (new PaymentPeriod())
            ->setStartDate(new \DateTimeImmutable('2025-01-01'))
            ->setEndDate(new \DateTimeImmutable('2025-01-31'));

        $calculation = (new SalaryCalculation())
            ->setEmployee($employee)
            ->setPeriod($period);

        $accrualRepo = $this->createMock(AccrualRepository::class);
        $accrualRepo->method('findByEmployeeAndPeriod')->willReturn([
            $this->amountObject('1000.00'),
            $this->amountObject('500.00'),
        ]);

        $retentionRepo = $this->createMock(RetentionRepository::class);
        $retentionRepo->method('findByEmployeeAndPeriod')->willReturn([
            $this->amountObject('50.00'),
        ]);

        $calcRepo = $this->createMock(SalaryCalculationRepository::class);
        $em = $this->createMock(EntityManagerInterface::class);

        $taxCache = $this->createMock(TaxTableCacheService::class);
        $taxCache->method('calculateTax')->willReturn('195.00');
        $taxCache->method('getBracketsForDate')->willReturn([
            ['threshold' => 0, 'rate' => 10],
            ['threshold' => 1000, 'rate' => 15],
        ]);

        $service = new PayrollCalculationService(
            $accrualRepo,
            $retentionRepo,
            $calcRepo,
            $taxCache,
            $em,
            new NullLogger()
        );

        $service->recalculate($calculation);

        self::assertSame('1500.00', $calculation->getGrossAmount());
        self::assertSame('195.00', $calculation->getTaxAmount());
        self::assertSame('50.00', $calculation->getDeductionAmount());
        self::assertSame('7.50', $calculation->getProcessingAmount());
        self::assertSame('1247.50', $calculation->getNetAmount());
    }

    private function amountObject(string $amount): object
    {
        return new class($amount) {
            public function __construct(private readonly string $amount)
            {
            }

            public function getAmount(): string
            {
                return $this->amount;
            }
        };
    }
}

