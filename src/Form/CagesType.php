<?php

namespace App\Form;

use App\Entity\Allees;
use App\Entity\Cages;
use App\Entity\Employes;
use App\Entity\Fonctionnalites;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CagesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('allee', EntityType::class, [
                'class' => Allees::class,
                'choice_label' => 'id',
            ])
            ->add('fonctionnalite', EntityType::class, [
                'class' => Fonctionnalites::class,
                'choice_label' => 'id',
            ])
            ->add('employes', EntityType::class, [
                'class' => Employes::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Cages::class,
        ]);
    }
}
