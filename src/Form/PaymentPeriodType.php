<?php

namespace App\Form;

use App\Entity\PaymentPeriod;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentPeriodType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('startDate', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Начало периода',
            ])
            ->add('endDate', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Окончание периода',
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Статус',
                'choices' => [
                    'Черновик' => PaymentPeriod::STATUS_DRAFT,
                    'Согласование' => PaymentPeriod::STATUS_APPROVAL,
                    'Реализовано' => PaymentPeriod::STATUS_IMPLEMENTED,
                ],
            ])
            ->add('notes', TextareaType::class, [
                'required' => false,
                'label' => 'Комментарий',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PaymentPeriod::class,
        ]);
    }
}

