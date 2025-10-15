<?php

namespace App\Form;

use App\Entity\CarnetMaladies;
use App\Entity\Carnets;
use App\Entity\Maladies;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CarnetMaladiesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateContraction')
            ->add('carnet', EntityType::class, [
                'class' => Carnets::class,
                'choice_label' => 'id',
            ])
            ->add('maladie', EntityType::class, [
                'class' => Maladies::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CarnetMaladies::class,
        ]);
    }
}
