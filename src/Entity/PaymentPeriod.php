<?php

namespace App\Entity;

use App\Repository\PaymentPeriodRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentPeriodRepository::class)]
class PaymentPeriod
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_APPROVAL = 'approval';
    public const STATUS_IMPLEMENTED = 'implemented';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'date_immutable')]
    private \DateTimeImmutable $startDate;

    #[ORM\Column(type: 'date_immutable')]
    private \DateTimeImmutable $endDate;

    #[ORM\Column(length: 20)]
    private string $status = self::STATUS_DRAFT;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $approvedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $implementedAt = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $notes = null;

    /** @var Collection<int, Accrual> */
    #[ORM\OneToMany(mappedBy: 'period', targetEntity: Accrual::class, cascade: ['remove'])]
    private Collection $accruals;

    /** @var Collection<int, Retention> */
    #[ORM\OneToMany(mappedBy: 'period', targetEntity: Retention::class, cascade: ['remove'])]
    private Collection $retentions;

    /** @var Collection<int, SalaryCalculation> */
    #[ORM\OneToMany(mappedBy: 'period', targetEntity: SalaryCalculation::class, cascade: ['remove'])]
    private Collection $salaryCalculations;

    /** @var Collection<int, PaySheet> */
    #[ORM\OneToMany(mappedBy: 'period', targetEntity: PaySheet::class, cascade: ['remove'])]
    private Collection $paySheets;

    /** @var Collection<int, Adjustment> */
    #[ORM\OneToMany(mappedBy: 'period', targetEntity: Adjustment::class, cascade: ['remove'])]
    private Collection $adjustments;

    public function __construct()
    {
        $this->startDate = new \DateTimeImmutable('first day of this month');
        $this->endDate = new \DateTimeImmutable('last day of this month');
        $this->accruals = new ArrayCollection();
        $this->retentions = new ArrayCollection();
        $this->salaryCalculations = new ArrayCollection();
        $this->paySheets = new ArrayCollection();
        $this->adjustments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStartDate(): \DateTimeImmutable
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeImmutable $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): \DateTimeImmutable
    {
        return $this->endDate;
    }

    public function setEndDate(\DateTimeImmutable $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getApprovedAt(): ?\DateTimeImmutable
    {
        return $this->approvedAt;
    }

    public function setApprovedAt(?\DateTimeImmutable $approvedAt): self
    {
        $this->approvedAt = $approvedAt;

        return $this;
    }

    public function getImplementedAt(): ?\DateTimeImmutable
    {
        return $this->implementedAt;
    }

    public function setImplementedAt(?\DateTimeImmutable $implementedAt): self
    {
        $this->implementedAt = $implementedAt;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): self
    {
        $this->notes = $notes;

        return $this;
    }

    /**
     * @return Collection<int, Accrual>
     */
    public function getAccruals(): Collection
    {
        return $this->accruals;
    }

    /**
     * @return Collection<int, Retention>
     */
    public function getRetentions(): Collection
    {
        return $this->retentions;
    }

    /**
     * @return Collection<int, SalaryCalculation>
     */
    public function getSalaryCalculations(): Collection
    {
        return $this->salaryCalculations;
    }

    /**
     * @return Collection<int, PaySheet>
     */
    public function getPaySheets(): Collection
    {
        return $this->paySheets;
    }

    /**
     * @return Collection<int, Adjustment>
     */
    public function getAdjustments(): Collection
    {
        return $this->adjustments;
    }
}

