<?php

namespace App\Form;

use App\Entity\TaxRule;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaxRuleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Название',
            ])
            ->add('effectiveFrom', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Действует с',
            ])
            ->add('effectiveTo', DateType::class, [
                'required' => false,
                'widget' => 'single_text',
                'label' => 'Действует до',
            ])
            ->add('brackets', CollectionType::class, [
                'label' => 'Ставки прогрессии',
                'entry_type' => TaxBracketType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
            ]);

        // Transform incoming POST data for brackets when user pastes JSON
        $builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event) {
            $data = $event->getData();
            if (isset($data['brackets']) && is_string($data['brackets'])) {
                $decoded = json_decode($data['brackets'], true);
                if (is_array($decoded)) {
                    $event->setData(array_replace($data, ['brackets' => $decoded]));
                }
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TaxRule::class,
        ]);
    }
}

