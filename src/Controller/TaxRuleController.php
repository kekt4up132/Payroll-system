<?php

namespace App\Controller;

use App\Entity\TaxRule;
use App\Form\TaxRuleType;
use App\Repository\TaxRuleRepository;
use App\Service\TaxTableCacheService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/tax-rules')]
class TaxRuleController extends AbstractController
{
    #[Route('/', name: 'tax_rule_index', methods: ['GET'])]
    public function index(TaxRuleRepository $repository): Response
    {
        return $this->render('tax_rule/index.html.twig', [
            'rules' => $repository->findBy([], ['effectiveFrom' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'tax_rule_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        TaxTableCacheService $cacheService
    ): Response {
        $rule = new TaxRule();
        $form = $this->createForm(TaxRuleType::class, $rule);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($rule);
            $em->flush();
            $cacheService->warmup();

            $this->addFlash('success', 'Новый налоговый регламент сохранён');

            return $this->redirectToRoute('tax_rule_index');
        }

        return $this->render('tax_rule/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'tax_rule_show', methods: ['GET'])]
    public function show(TaxRule $rule): Response
    {
        return $this->render('tax_rule/show.html.twig', [
            'rule' => $rule,
        ]);
    }

    #[Route('/{id}/edit', name: 'tax_rule_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        TaxRule $rule,
        EntityManagerInterface $em,
        TaxTableCacheService $cacheService
    ): Response {
        $form = $this->createForm(TaxRuleType::class, $rule);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $cacheService->warmup(true);
            $this->addFlash('success', 'Налоговое правило обновлено');

            return $this->redirectToRoute('tax_rule_index');
        }

        return $this->render('tax_rule/edit.html.twig', [
            'rule' => $rule,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'tax_rule_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        TaxRule $rule,
        EntityManagerInterface $em,
        TaxTableCacheService $cacheService
    ): Response {
        if ($this->isCsrfTokenValid('delete'.$rule->getId(), $request->request->get('_token'))) {
            $em->remove($rule);
            $em->flush();
            $cacheService->warmup(true);
            $this->addFlash('info', 'Налоговое правило удалено');
        }

        return $this->redirectToRoute('tax_rule_index');
    }
}

