<?php

namespace App\Form;

use App\Entity\Employee;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'label' => 'ФИО',
            ])
            ->add('iin', TextType::class, [
                'label' => 'ИИН',
            ])
            ->add('bankAccount', TextType::class, [
                'label' => 'Банковский счёт',
            ])
            ->add('employmentType', ChoiceType::class, [
                'label' => 'Тип занятости',
                'choices' => [
                    'Штат' => 'staff',
                    'Совместитель' => 'part_time',
                    'Контрактор' => 'contract',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Employee::class,
        ]);
    }
}

