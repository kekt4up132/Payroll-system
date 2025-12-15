<?php

namespace App\Controller;

use App\Entity\Accrual;
use App\Form\AccrualType;
use App\Repository\AccrualRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/accruals')]
class AccrualController extends AbstractController
{
    #[Route('/', name: 'accrual_index', methods: ['GET'])]
    public function index(AccrualRepository $repository): Response
    {
        return $this->render('accrual/index.html.twig', [
            'accruals' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'accrual_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $accrual = new Accrual();
        $form = $this->createForm(AccrualType::class, $accrual);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($accrual);
            $em->flush();
            $this->addFlash('success', 'Начисление создано');

            return $this->redirectToRoute('accrual_index');
        }

        return $this->render('accrual/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'accrual_show', methods: ['GET'])]
    public function show(Accrual $accrual): Response
    {
        return $this->render('accrual/show.html.twig', [
            'accrual' => $accrual,
        ]);
    }

    #[Route('/{id}/edit', name: 'accrual_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Accrual $accrual, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(AccrualType::class, $accrual);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Начисление обновлено');

            return $this->redirectToRoute('accrual_index');
        }

        return $this->render('accrual/edit.html.twig', [
            'accrual' => $accrual,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'accrual_delete', methods: ['POST'])]
    public function delete(Request $request, Accrual $accrual, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$accrual->getId(), $request->request->get('_token'))) {
            $em->remove($accrual);
            $em->flush();
            $this->addFlash('info', 'Начисление удалено');
        }

        return $this->redirectToRoute('accrual_index');
    }
}

