<?php

namespace App\Controller;

use App\Repository\AdjustmentRepository;
use App\Repository\EmployeeRepository;
use App\Repository\PaymentPeriodRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    #[Route('/dashboard', name: 'app_dashboard', methods: ['GET'])]
    public function index(
        EmployeeRepository $employeeRepository,
        PaymentPeriodRepository $paymentPeriodRepository,
        AdjustmentRepository $adjustmentRepository
    ): Response {
        $stats = $employeeRepository->getDashboardStats();
        $periods = $paymentPeriodRepository->findPeriodsNeedingAttention();
        $adjustments = $adjustmentRepository->findRecent();

        return $this->render('dashboard/index.html.twig', [
            'stats' => $stats,
            'periods' => $periods,
            'adjustments' => $adjustments,
        ]);
    }
}

