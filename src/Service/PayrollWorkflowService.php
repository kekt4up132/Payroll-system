<?php

namespace App\Service;

use App\Entity\PaymentPeriod;
use Symfony\Component\Workflow\WorkflowInterface;

class PayrollWorkflowService
{
    public function __construct(
        private readonly WorkflowInterface $paymentPeriodWorkflow,
    ) {
    }

    public function applyTransition(PaymentPeriod $period, string $transition): void
    {
        if (!$this->paymentPeriodWorkflow->can($period, $transition)) {
            throw new \RuntimeException(sprintf('Transition "%s" is not allowed', $transition));
        }

        $this->paymentPeriodWorkflow->apply($period, $transition);

        if ('approve' === $transition) {
            $period->setApprovedAt(new \DateTimeImmutable());
        }

        if ('implement' === $transition) {
            $period->setImplementedAt(new \DateTimeImmutable());
        }
    }
}

