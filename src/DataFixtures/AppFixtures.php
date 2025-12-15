<?php

namespace App\DataFixtures;

use App\Entity\Accrual;
use App\Entity\Adjustment;
use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use App\Entity\Retention;
use App\Entity\TaxRule;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('ru_RU');

        $employees = [];
        for ($i = 0; $i < 10; ++$i) {
            $employee = (new Employee())
                ->setFullName($faker->name())
                ->setIin($faker->numerify('############'))
                ->setBankAccount('KZ'. $faker->numerify('########################'))
                ->setEmploymentType($faker->randomElement(['staff', 'part_time', 'contract']));

            $manager->persist($employee);
            $employees[] = $employee;
        }

        $period = (new PaymentPeriod())
            ->setStartDate(new \DateTimeImmutable('first day of last month'))
            ->setEndDate(new \DateTimeImmutable('last day of last month'))
            ->setStatus(PaymentPeriod::STATUS_DRAFT);
        $manager->persist($period);

        foreach ($employees as $employee) {
            $accrual = (new Accrual())
                ->setEmployee($employee)
                ->setPeriod($period)
                ->setType('Основная зарплата')
                ->setAmount(number_format($faker->numberBetween(250000, 450000), 2, '.', ''));
            $manager->persist($accrual);

            if ($faker->boolean(30)) {
                $retention = (new Retention())
                    ->setEmployee($employee)
                    ->setPeriod($period)
                    ->setType('Штраф')
                    ->setAmount(number_format($faker->numberBetween(5000, 20000), 2, '.', ''));
                $manager->persist($retention);
            }
        }

        $taxRule = (new TaxRule())
            ->setName('Базовая шкала 2025')
            ->setEffectiveFrom(new \DateTimeImmutable('2025-01-01'))
            ->setBrackets([
                ['threshold' => 0, 'rate' => 10],
                ['threshold' => 200000, 'rate' => 12],
                ['threshold' => 400000, 'rate' => 15],
            ]);
        $manager->persist($taxRule);

        $adjustment = (new Adjustment())
            ->setField('accrual')
            ->setReason('Корректировка премии по KPI')
            ->setCreatedBy('payroll.manager@example.com');
        $manager->persist($adjustment);

        $manager->flush();
    }
}