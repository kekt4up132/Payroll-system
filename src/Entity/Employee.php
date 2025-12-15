<?php

namespace App\Entity;

use App\Repository\EmployeeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Employee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $fullName;

    #[ORM\Column(length: 12, unique: true)]
    private string $iin;

    #[ORM\Column(length: 34)]
    private string $bankAccount;

    #[ORM\Column(length: 50)]
    private string $employmentType;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;

    /** @var Collection<int, Accrual> */
    #[ORM\OneToMany(mappedBy: 'employee', targetEntity: Accrual::class, cascade: ['persist', 'remove'])]
    private Collection $accruals;

    /** @var Collection<int, Retention> */
    #[ORM\OneToMany(mappedBy: 'employee', targetEntity: Retention::class, cascade: ['persist', 'remove'])]
    private Collection $retentions;

    /** @var Collection<int, SalaryCalculation> */
    #[ORM\OneToMany(mappedBy: 'employee', targetEntity: SalaryCalculation::class, cascade: ['persist', 'remove'])]
    private Collection $salaryCalculations;

    /** @var Collection<int, PaySheet> */
    #[ORM\OneToMany(mappedBy: 'employee', targetEntity: PaySheet::class, cascade: ['persist', 'remove'])]
    private Collection $paySheets;

    /** @var Collection<int, Adjustment> */
    #[ORM\OneToMany(mappedBy: 'employee', targetEntity: Adjustment::class, cascade: ['persist', 'remove'])]
    private Collection $adjustments;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
        $this->accruals = new ArrayCollection();
        $this->retentions = new ArrayCollection();
        $this->salaryCalculations = new ArrayCollection();
        $this->paySheets = new ArrayCollection();
        $this->adjustments = new ArrayCollection();
    }

    #[ORM\PreUpdate]
    public function touch(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): self
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getIin(): string
    {
        return $this->iin;
    }

    public function setIin(string $iin): self
    {
        $this->iin = $iin;

        return $this;
    }

    public function getBankAccount(): string
    {
        return $this->bankAccount;
    }

    public function setBankAccount(string $bankAccount): self
    {
        $this->bankAccount = $bankAccount;

        return $this;
    }

    public function getEmploymentType(): string
    {
        return $this->employmentType;
    }

    public function setEmploymentType(string $employmentType): self
    {
        $this->employmentType = $employmentType;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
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

