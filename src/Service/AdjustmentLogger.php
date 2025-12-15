<?php

namespace App\Service;

use App\Entity\Adjustment;
use Psr\Log\LoggerInterface;

class AdjustmentLogger
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function log(Adjustment $adjustment): void
    {
        $this->logger->channel('adjustments')->info('Manual adjustment recorded', [
            'id' => $adjustment->getId(),
            'field' => $adjustment->getField(),
            'employee' => $adjustment->getEmployee()?->getId(),
            'period' => $adjustment->getPeriod()?->getId(),
            'reason' => $adjustment->getReason(),
            'createdBy' => $adjustment->getCreatedBy(),
        ]);
    }
}

