<?php

namespace App\Message;

class GeneratePayslipMessage
{
    public function __construct(
        private readonly int $paysheetId
    ) {
    }

    public function getPaysheetId(): int
    {
        return $this->paysheetId;
    }
}

