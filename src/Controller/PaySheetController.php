<?php

namespace App\Controller;

use App\Entity\PaySheet;
use App\Form\PaySheetType;
use App\Message\GeneratePayslipMessage;
use App\Repository\PaySheetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/paysheets')]
class PaySheetController extends AbstractController
{
    #[Route('/', name: 'paysheet_index', methods: ['GET'])]
    public function index(PaySheetRepository $repository): Response
    {
        return $this->render('paysheet/index.html.twig', [
            'paysheets' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'paysheet_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        MessageBusInterface $bus
    ): Response {
        $paysheet = new PaySheet();
        $form = $this->createForm(PaySheetType::class, $paysheet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($paysheet);
            $em->flush();
            $bus->dispatch(new GeneratePayslipMessage($paysheet->getId()));

            $this->addFlash('success', 'Платёжная ведомость поставлена в очередь');

            return $this->redirectToRoute('paysheet_index');
        }

        return $this->render('paysheet/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'paysheet_show', methods: ['GET'])]
    public function show(PaySheet $paysheet): Response
    {
        return $this->render('paysheet/show.html.twig', [
            'paysheet' => $paysheet,
        ]);
    }

    #[Route('/{id}/edit', name: 'paysheet_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        PaySheet $paysheet,
        EntityManagerInterface $em
    ): Response {
        $form = $this->createForm(PaySheetType::class, $paysheet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Платёжная ведомость обновлена');

            return $this->redirectToRoute('paysheet_index');
        }

        return $this->render('paysheet/edit.html.twig', [
            'form' => $form,
            'paysheet' => $paysheet,
        ]);
    }

    #[Route('/{id}/regenerate', name: 'paysheet_regenerate', methods: ['POST'])]
    public function regenerate(
        Request $request,
        PaySheet $paysheet,
        MessageBusInterface $bus
    ): Response {
        if (!$this->isCsrfTokenValid('regenerate'.$paysheet->getId(), $request->request->get('_token'))) {
            $this->addFlash('danger', 'Неверный CSRF токен');

            return $this->redirectToRoute('paysheet_show', ['id' => $paysheet->getId()]);
        }

        $bus->dispatch(new GeneratePayslipMessage($paysheet->getId()));
        $this->addFlash('info', 'Платёжный лист повторно поставлен в очередь');

        return $this->redirectToRoute('paysheet_show', ['id' => $paysheet->getId()]);
    }

    #[Route('/{id}', name: 'paysheet_delete', methods: ['POST'])]
    public function delete(Request $request, PaySheet $paysheet, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$paysheet->getId(), $request->request->get('_token'))) {
            $em->remove($paysheet);
            $em->flush();
            $this->addFlash('info', 'Ведомость удалена');
        }

        return $this->redirectToRoute('paysheet_index');
    }
}

