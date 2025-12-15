<?php

namespace App\Controller;

use App\Entity\SalaryCalculation;
use App\Form\SalaryCalculationType;
use App\Repository\SalaryCalculationRepository;
use App\Service\PayrollCalculationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/salary-calculations')]
class SalaryCalculationController extends AbstractController
{
    #[Route('/', name: 'salary_calculation_index', methods: ['GET'])]
    public function index(SalaryCalculationRepository $repository): Response
    {
        return $this->render('salary_calculation/index.html.twig', [
            'calculations' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'salary_calculation_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        PayrollCalculationService $calculationService,
        EntityManagerInterface $em
    ): Response {
        $calculation = new SalaryCalculation();
        $form = $this->createForm(SalaryCalculationType::class, $calculation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $calculationService->recalculate($calculation);
            $em->persist($calculation);
            $em->flush();

            $this->addFlash('success', 'Расчёт создан');

            return $this->redirectToRoute('salary_calculation_index');
        }

        return $this->render('salary_calculation/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/recalculate/{id}', name: 'salary_calculation_recalculate', methods: ['POST'])]
    public function recalculate(
        Request $request,
        SalaryCalculation $calculation,
        PayrollCalculationService $calculationService,
        EntityManagerInterface $em
    ): Response {
        if (!$this->isCsrfTokenValid('recalculate'.$calculation->getId(), $request->request->get('_token'))) {
            $this->addFlash('danger', 'Неверный CSRF токен');

            return $this->redirectToRoute('salary_calculation_show', ['id' => $calculation->getId()]);
        }

        $calculationService->recalculate($calculation);
        $em->flush();

        $this->addFlash('info', 'Расчёт обновлён');

        return $this->redirectToRoute('salary_calculation_show', ['id' => $calculation->getId()]);
    }

    #[Route('/{id}', name: 'salary_calculation_show', methods: ['GET'])]
    public function show(SalaryCalculation $calculation): Response
    {
        return $this->render('salary_calculation/show.html.twig', [
            'calculation' => $calculation,
        ]);
    }

    #[Route('/{id}/edit', name: 'salary_calculation_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        SalaryCalculation $calculation,
        PayrollCalculationService $calculationService,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(SalaryCalculationType::class, $calculation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $calculationService->recalculate($calculation);
            $em->flush();
            $this->addFlash('success', 'Расчёт обновлён');

            return $this->redirectToRoute('salary_calculation_index');
        }

        return $this->render('salary_calculation/edit.html.twig', [
            'form' => $form,
            'calculation' => $calculation,
        ]);
    }

    #[Route('/{id}', name: 'salary_calculation_delete', methods: ['POST'])]
    public function delete(Request $request, SalaryCalculation $calculation, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$calculation->getId(), $request->request->get('_token'))) {
            $em->remove($calculation);
            $em->flush();
            $this->addFlash('info', 'Расчёт удалён');
        }

        return $this->redirectToRoute('salary_calculation_index');
    }
}

