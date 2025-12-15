<?php

namespace App\MessageHandler;

use App\Entity\PaySheet;
use App\Message\GeneratePayslipMessage;
use App\Repository\PaySheetRepository;
use App\Service\PayslipGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class GeneratePayslipHandler
{
    public function __construct(
        private readonly PaySheetRepository $repository,
        private readonly EntityManagerInterface $em,
        private readonly PayslipGenerator $generator
    ) {
    }

    public function __invoke(GeneratePayslipMessage $message): void
    {
        $paysheet = $this->repository->find($message->getPaysheetId());
        if (!$paysheet instanceof PaySheet) {
            return;
        }

        $this->generator->generate($paysheet);
        $this->em->flush();
    }
}

