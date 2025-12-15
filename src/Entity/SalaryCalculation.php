<?php

namespace App\Entity;

use App\Repository\SalaryCalculationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SalaryCalculationRepository::class)]
class SalaryCalculation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'salaryCalculations')]
    #[ORM\JoinColumn(nullable: false)]
    private Employee $employee;

    #[ORM\ManyToOne(inversedBy: 'salaryCalculations')]
    #[ORM\JoinColumn(nullable: false)]
    private PaymentPeriod $period;

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $grossAmount = '0.00';

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $netAmount = '0.00';

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $taxAmount = '0.00';

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $deductionAmount = '0.00';

    #[ORM\Column(type: 'decimal', precision: 14, scale: 2)]
    private string $processingAmount = '0.00';

    #[ORM\Column(length: 3)]
    private string $currency = 'KZT';

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $calculatedAt = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $details = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmployee(): Employee
    {
        return $this->employee;
    }

    public function setEmployee(Employee $employee): self
    {
        $this->employee = $employee;

        return $this;
    }

    public function getPeriod(): PaymentPeriod
    {
        return $this->period;
    }

    public function setPeriod(PaymentPeriod $period): self
    {
        $this->period = $period;

        return $this;
    }

    public function getGrossAmount(): string
    {
        return $this->grossAmount;
    }

    public function setGrossAmount(string $grossAmount): self
    {
        $this->grossAmount = $grossAmount;

        return $this;
    }

    public function getNetAmount(): string
    {
        return $this->netAmount;
    }

    public function setNetAmount(string $netAmount): self
    {
        $this->netAmount = $netAmount;

        return $this;
    }

    public function getTaxAmount(): string
    {
        return $this->taxAmount;
    }

    public function setTaxAmount(string $taxAmount): self
    {
        $this->taxAmount = $taxAmount;

        return $this;
    }

    public function getDeductionAmount(): string
    {
        return $this->deductionAmount;
    }

    public function setDeductionAmount(string $deductionAmount): self
    {
        $this->deductionAmount = $deductionAmount;

        return $this;
    }

    public function getProcessingAmount(): string
    {
        return $this->processingAmount;
    }

    public function setProcessingAmount(string $processingAmount): self
    {
        $this->processingAmount = $processingAmount;

        return $this;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    public function getCalculatedAt(): ?\DateTimeImmutable
    {
        return $this->calculatedAt;
    }

    public function setCalculatedAt(?\DateTimeImmutable $calculatedAt): self
    {
        $this->calculatedAt = $calculatedAt;

        return $this;
    }

    public function getDetails(): ?array
    {
        return $this->details;
    }

    public function setDetails(?array $details): self
    {
        $this->details = $details;

        return $this;
    }
}

