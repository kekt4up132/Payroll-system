<?php

namespace App\Controller;

use App\Service\TaxTableCacheService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;

class CacheController extends AbstractController
{
    #[Route('/cache/tax', name: 'cache_tax', methods: ['POST'])]
    public function warmTax(TaxTableCacheService $service): RedirectResponse
    {
        $service->warmup(true);
        $this->addFlash('success', 'Кэш налоговых таблиц обновлён');

        return $this->redirectToRoute('app_dashboard');
    }
}

