<?php

namespace App\Form;

use App\Entity\Carnets;
use App\Entity\CarnetVaccins;
use App\Entity\Vaccins;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CarnetVaccinsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateVaccination')
            ->add('carnet', EntityType::class, [
                'class' => Carnets::class,
                'choice_label' => 'id',
            ])
            ->add('vaccin', EntityType::class, [
                'class' => Vaccins::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CarnetVaccins::class,
        ]);
    }
}
