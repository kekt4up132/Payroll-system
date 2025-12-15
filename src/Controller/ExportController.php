<?php

namespace App\Controller;

use App\Entity\PaymentPeriod;
use App\Repository\SalaryCalculationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exports')]
class ExportController extends AbstractController
{
    #[Route('/tax/{id}', name: 'export_tax_period', methods: ['GET'])]
    public function taxReport(
        PaymentPeriod $period,
        SalaryCalculationRepository $repository
    ): Response {
        $rows = [
            ['employee_id', 'net_amount', 'tax_amount', 'period_start', 'period_end'],
        ];

        foreach ($repository->findBy(['period' => $period]) as $calculation) {
            $rows[] = [
                $calculation->getEmployee()->getIin(),
                $calculation->getNetAmount(),
                $calculation->getTaxAmount(),
                $period->getStartDate()->format('Y-m-d'),
                $period->getEndDate()->format('Y-m-d'),
            ];
        }

        $handle = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($handle, $row, ';');
        }
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return new Response(
            $content,
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => sprintf('attachment; filename="tax-report-%d.csv"', $period->getId()),
            ]
        );
    }
}

