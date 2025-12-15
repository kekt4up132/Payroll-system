<?php

namespace App\Service;

use App\Entity\PaySheet;
use App\Repository\SalaryCalculationRepository;
use Symfony\Component\Filesystem\Filesystem;
use Twig\Environment;

class PayslipGenerator
{
    public function __construct(
        private readonly Environment $twig,
        private readonly Filesystem $filesystem,
        private readonly SalaryCalculationRepository $calculationRepository,
        private readonly string $projectDir,
    ) {
    }

    public function generate(PaySheet $paysheet): void
    {
        $calculation = $this->calculationRepository->findOneBy([
            'employee' => $paysheet->getEmployee(),
            'period' => $paysheet->getPeriod(),
        ]);

        $content = $this->twig->render('paysheet/pdf.html.twig', [
            'paysheet' => $paysheet,
            'calculation' => $calculation,
        ]);

        $targetDir = $this->projectDir.'/public/payslips';
        $this->filesystem->mkdir($targetDir);

        $filename = sprintf('%s/payslip_%d.pdf', $targetDir, $paysheet->getId());
        $this->filesystem->dumpFile($filename, $content);

        $paysheet->setPdfPath(str_replace($this->projectDir.'/public', '', $filename));
        $paysheet->setGeneratedAt(new \DateTimeImmutable());
        $paysheet->setStatus(PaySheet::STATUS_GENERATED);
    }
}

