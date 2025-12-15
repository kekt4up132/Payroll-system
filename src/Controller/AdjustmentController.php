<?php

namespace App\Controller;

use App\Entity\Adjustment;
use App\Form\AdjustmentType;
use App\Repository\AdjustmentRepository;
use App\Service\AdjustmentLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/adjustments')]
class AdjustmentController extends AbstractController
{
    #[Route('/', name: 'adjustment_index', methods: ['GET'])]
    public function index(AdjustmentRepository $repository): Response
    {
        return $this->render('adjustment/index.html.twig', [
            'adjustments' => $repository->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'adjustment_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        AdjustmentLogger $logger
    ): Response {
        $adjustment = new Adjustment();
        $form = $this->createForm(AdjustmentType::class, $adjustment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($adjustment);
            $em->flush();
            $logger->log($adjustment);

            $this->addFlash('success', 'Корректировка зафиксирована');

            return $this->redirectToRoute('adjustment_index');
        }

        return $this->render('adjustment/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'adjustment_show', methods: ['GET'])]
    public function show(Adjustment $adjustment): Response
    {
        return $this->render('adjustment/show.html.twig', [
            'adjustment' => $adjustment,
        ]);
    }
}

