<?php

namespace App\Service;

use App\Repository\TaxRuleRepository;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class TaxTableCacheService
{
    private const CACHE_KEY = 'payroll.tax_rules';

    public function __construct(
        private readonly TaxRuleRepository $repository,
        private readonly CacheInterface $cache,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Warm cache with all tax rules.
     */
    public function warmup(bool $force = false): void
    {
        if ($force) {
            $this->cache->delete(self::CACHE_KEY);
        }

        $this->cache->get(self::CACHE_KEY, fn (ItemInterface $item) => $this->loadRules($item));
    }

    /**
     * Calculates progressive tax for the specified income.
     */
    public function calculateTax(string $amount, \DateTimeImmutable $date): string
    {
        $income = (float) $amount;
        $brackets = $this->getBracketsForDate($date);

        if (empty($brackets)) {
            return '0.00';
        }

        usort($brackets, static fn (array $a, array $b) => ($a['threshold'] ?? 0) <=> ($b['threshold'] ?? 0));

        $tax = 0.0;
        $previousThreshold = 0.0;

        foreach ($brackets as $bracket) {
            $threshold = (float) ($bracket['threshold'] ?? 0);
            $rate = (float) ($bracket['rate'] ?? 0);

            if ($income <= $threshold) {
                $tax += max(0, $income - $previousThreshold) * $rate / 100;
                break;
            }

            $tax += max(0, $threshold - $previousThreshold) * $rate / 100;
            $previousThreshold = $threshold;
        }

        if ($income > $previousThreshold) {
            $lastBracket = end($brackets);
            $tax += ($income - $previousThreshold) * ((float) ($lastBracket['rate'] ?? 0)) / 100;
        }

        return number_format($tax, 2, '.', '');
    }

    /**
     * @return array<int, array{threshold: float, rate: float}>
     */
    public function getBracketsForDate(\DateTimeImmutable $date): array
    {
        /** @var array<int, array<string, mixed>> $rules */
        $rules = $this->cache->get(self::CACHE_KEY, fn (ItemInterface $item) => $this->loadRules($item));

        foreach ($rules as $rule) {
            $from = new \DateTimeImmutable($rule['effectiveFrom']);
            $to = $rule['effectiveTo'] ? new \DateTimeImmutable($rule['effectiveTo']) : null;

            if ($from <= $date && (null === $to || $to >= $date)) {
                return $rule['brackets'];
            }
        }

        return [];
    }

    private function loadRules(ItemInterface $item): array
    {
        $item->expiresAfter(3600);

        $data = [];
        foreach ($this->repository->findAll() as $rule) {
            $data[] = [
                'id' => $rule->getId(),
                'name' => $rule->getName(),
                'effectiveFrom' => $rule->getEffectiveFrom()->format('Y-m-d'),
                'effectiveTo' => $rule->getEffectiveTo()?->format('Y-m-d'),
                'brackets' => $rule->getBrackets(),
            ];
        }

        $this->logger->info('Tax tables cached', ['count' => count($data)]);

        return $data;
    }
}

