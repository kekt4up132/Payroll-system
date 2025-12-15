<?php

namespace App\Form;

use App\Entity\Employee;
use App\Entity\PaySheet;
use App\Entity\PaymentPeriod;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaySheetType extends AbstractType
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
                    '%s – %s',
                    $period->getStartDate()->format('d.m.Y'),
                    $period->getEndDate()->format('d.m.Y')
                ),
                'label' => 'Период',
            ])
            ->add('pdfPath', TextType::class, [
                'label' => 'Путь к PDF',
                'required' => false,
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Статус',
                'choices' => [
                    'Готовится' => PaySheet::STATUS_PENDING,
                    'Готово' => PaySheet::STATUS_GENERATED,
                    'Ошибка' => PaySheet::STATUS_FAILED,
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PaySheet::class,
        ]);
    }
}

