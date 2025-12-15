<?php

namespace App\Controller;

use App\Entity\Retention;
use App\Form\RetentionType;
use App\Repository\RetentionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/retentions')]
class RetentionController extends AbstractController
{
    #[Route('/', name: 'retention_index', methods: ['GET'])]
    public function index(RetentionRepository $repository): Response
    {
        return $this->render('retention/index.html.twig', [
            'retentions' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'retention_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $retention = new Retention();
        $form = $this->createForm(RetentionType::class, $retention);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($retention);
            $em->flush();
            $this->addFlash('success', 'Удержание создано');

            return $this->redirectToRoute('retention_index');
        }

        return $this->render('retention/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'retention_show', methods: ['GET'])]
    public function show(Retention $retention): Response
    {
        return $this->render('retention/show.html.twig', [
            'retention' => $retention,
        ]);
    }

    #[Route('/{id}/edit', name: 'retention_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Retention $retention, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(RetentionType::class, $retention);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Удержание обновлено');

            return $this->redirectToRoute('retention_index');
        }

        return $this->render('retention/edit.html.twig', [
            'retention' => $retention,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'retention_delete', methods: ['POST'])]
    public function delete(Request $request, Retention $retention, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$retention->getId(), $request->request->get('_token'))) {
            $em->remove($retention);
            $em->flush();
            $this->addFlash('info', 'Удержание удалено');
        }

        return $this->redirectToRoute('retention_index');
    }
}

