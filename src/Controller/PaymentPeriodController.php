<?php

namespace App\Controller;

use App\Entity\PaymentPeriod;
use App\Form\PaymentPeriodType;
use App\Repository\PaymentPeriodRepository;
use App\Service\PayrollWorkflowService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/periods')]
class PaymentPeriodController extends AbstractController
{
    #[Route('/', name: 'period_index', methods: ['GET'])]
    public function index(PaymentPeriodRepository $repository): Response
    {
        return $this->render('period/index.html.twig', [
            'periods' => $repository->findBy([], ['startDate' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'period_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $period = new PaymentPeriod();
        $form = $this->createForm(PaymentPeriodType::class, $period);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($period);
            $em->flush();
            $this->addFlash('success', 'Период создан');

            return $this->redirectToRoute('period_index');
        }

        return $this->render('period/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'period_show', methods: ['GET'])]
    public function show(PaymentPeriod $period): Response
    {
        return $this->render('period/show.html.twig', [
            'period' => $period,
        ]);
    }

    #[Route('/{id}/edit', name: 'period_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, PaymentPeriod $period, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PaymentPeriodType::class, $period);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Период обновлён');

            return $this->redirectToRoute('period_index');
        }

        return $this->render('period/edit.html.twig', [
            'form' => $form,
            'period' => $period,
        ]);
    }

    #[Route('/{id}/workflow/{transition}', name: 'period_workflow', methods: ['POST'])]
    public function transition(
        Request $request,
        PaymentPeriod $period,
        string $transition,
        PayrollWorkflowService $workflowService
    ): Response {
        if (!$this->isCsrfTokenValid('transition'.$period->getId().$transition, $request->request->get('_token'))) {
            $this->addFlash('danger', 'Неверный CSRF токен');

            return $this->redirectToRoute('period_show', ['id' => $period->getId()]);
        }

        $workflowService->applyTransition($period, $transition);

        $this->addFlash('success', sprintf('Переход %s выполнен', $transition));

        return $this->redirectToRoute('period_show', ['id' => $period->getId()]);
    }

    #[Route('/{id}', name: 'period_delete', methods: ['POST'])]
    public function delete(Request $request, PaymentPeriod $period, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$period->getId(), $request->request->get('_token'))) {
            $em->remove($period);
            $em->flush();
            $this->addFlash('info', 'Период удалён');
        }

        return $this->redirectToRoute('period_index');
    }
}

