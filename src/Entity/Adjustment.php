<?php

namespace App\Entity;

use App\Repository\AdjustmentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdjustmentRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Adjustment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'adjustments')]
    private ?Employee $employee = null;

    #[ORM\ManyToOne(inversedBy: 'adjustments')]
    private ?PaymentPeriod $period = null;

    #[ORM\Column(length: 100)]
    private string $field;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $oldValue = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $newValue = null;

    #[ORM\Column(type: 'text')]
    private string $reason;

    #[ORM\Column(length: 150)]
    private string $createdBy;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $context = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmployee(): ?Employee
    {
        return $this->employee;
    }

    public function setEmployee(?Employee $employee): self
    {
        $this->employee = $employee;

        return $this;
    }

    public function getPeriod(): ?PaymentPeriod
    {
        return $this->period;
    }

    public function setPeriod(?PaymentPeriod $period): self
    {
        $this->period = $period;

        return $this;
    }

    public function getField(): string
    {
        return $this->field;
    }

    public function setField(string $field): self
    {
        $this->field = $field;

        return $this;
    }

    public function getOldValue(): ?array
    {
        return $this->oldValue;
    }

    public function setOldValue(?array $oldValue): self
    {
        $this->oldValue = $oldValue;

        return $this;
    }

    public function getNewValue(): ?array
    {
        return $this->newValue;
    }

    public function setNewValue(?array $newValue): self
    {
        $this->newValue = $newValue;

        return $this;
    }

    public function getReason(): string
    {
        return $this->reason;
    }

    public function setReason(string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }

    public function getCreatedBy(): string
    {
        return $this->createdBy;
    }

    public function setCreatedBy(string $createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getContext(): ?array
    {
        return $this->context;
    }

    public function setContext(?array $context): self
    {
        $this->context = $context;

        return $this;
    }
}

