<?php

namespace App\Form;

use App\Entity\Adresses;
use App\Entity\Animals;
use App\Entity\Cages;
use App\Entity\Employes;
use App\Entity\Menus;
use App\Entity\Postes;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('prenom')
            ->add('menus', EntityType::class, [
                'class' => Menus::class,
                'choice_label' => 'id',
            ])
            ->add('adresse', EntityType::class, [
                'class' => Adresses::class,
                'choice_label' => 'id',
            ])
            ->add('poste', EntityType::class, [
                'class' => Postes::class,
                'choice_label' => 'id',
            ])
            ->add('animals', EntityType::class, [
                'class' => Animals::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
            ->add('cages', EntityType::class, [
                'class' => Cages::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Employes::class,
        ]);
    }
}
