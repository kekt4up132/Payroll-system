<?php

namespace App\Form;

use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use App\Entity\Retention;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RetentionType extends AbstractType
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
            ->add('type', TextType::class, [
                'label' => 'Тип удержания',
            ])
            ->add('amount', MoneyType::class, [
                'label' => 'Сумма',
                'currency' => 'KZT',
                'scale' => 2,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Retention::class,
        ]);
    }
}

