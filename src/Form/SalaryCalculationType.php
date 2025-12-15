<?php

namespace App\Form;

use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use App\Entity\SalaryCalculation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SalaryCalculationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('employee', EntityType::class, [
                'class' => Employee::class,
                'choice_label' => 'fullName',
                'label' => 'Сотрудник',
            ])
            ->add('period', EntityType::class, [
                'class' => PaymentPeriod::class,
                'choice_label' => fn (PaymentPeriod $period) => sprintf(
                    '%s – %s (%s)',
                    $period->getStartDate()->format('d.m.Y'),
                    $period->getEndDate()->format('d.m.Y'),
                    $period->getStatus()
                ),
                'label' => 'Период',
            ])
            ->add('grossAmount', MoneyType::class, [
                'currency' => 'KZT',
                'label' => 'Начислено',
            ])
            ->add('taxAmount', MoneyType::class, [
                'currency' => 'KZT',
                'label' => 'Налоги',
            ])
            ->add('deductionAmount', MoneyType::class, [
                'currency' => 'KZT',
                'label' => 'Удержания',
            ])
            ->add('processingAmount', MoneyType::class, [
                'currency' => 'KZT',
                'label' => 'Обработка/комиссии',
            ])
            ->add('netAmount', MoneyType::class, [
                'currency' => 'KZT',
                'label' => 'К выплате',
            ])
            ->add('currency', TextType::class, [
                'label' => 'Валюта',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SalaryCalculation::class,
        ]);
    }
}

