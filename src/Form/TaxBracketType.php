<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class TaxBracketType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('threshold', TextType::class, [
                'label' => 'Порог',
            ])
            ->add('rate', TextType::class, [
                'label' => 'Ставка (%)',
            ]);
    }
}

