<?php

namespace App\Form;

use App\Entity\Adjustment;
use App\Entity\Employee;
use App\Entity\PaymentPeriod;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AdjustmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('employee', EntityType::class, [
                'class' => Employee::class,
                'choice_label' => 'fullName',
                'required' => false,
                'label' => 'Сотрудник',
            ])
            ->add('period', EntityType::class, [
                'class' => PaymentPeriod::class,
                'choice_label' => fn (PaymentPeriod $period) => sprintf(
                    '%s – %s',
                    $period->getStartDate()->format('d.m.Y'),
                    $period->getEndDate()->format('d.m.Y')
                ),
                'required' => false,
                'label' => 'Период',
            ])
            ->add('field', TextType::class, [
                'label' => 'Поле',
            ])
            ->add('reason', TextareaType::class, [
                'label' => 'Причина',
            ])
            ->add('createdBy', TextType::class, [
                'label' => 'Автор',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Adjustment::class,
        ]);
    }
}

