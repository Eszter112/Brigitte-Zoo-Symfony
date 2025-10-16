<?php

namespace App\Form;

use App\Entity\Adoptants;
use App\Entity\Animals;
use App\Entity\Cages;
use App\Entity\Carnets;
use App\Entity\Classes;
use App\Entity\Employes;
use App\Entity\Enfants;
use App\Entity\Especes;
use App\Entity\Familles;
use App\Entity\Menus;
use App\Entity\Ordres;
use App\Entity\Origines;
use App\Entity\Parents;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AnimalsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('race')
            ->add('sexe')
            ->add('dateNaissance')
            ->add('dateArrivee')
            ->add('domestique')
            ->add('carnets', EntityType::class, [
                'class' => Carnets::class,
                'choice_label' => 'id',
            ])
            ->add('classe', EntityType::class, [
                'class' => Classes::class,
                'choice_label' => 'id',
            ])
            ->add('ordre', EntityType::class, [
                'class' => Ordres::class,
                'choice_label' => 'id',
            ])
            ->add('famille', EntityType::class, [
                'class' => Familles::class,
                'choice_label' => 'id',
            ])
            ->add('espece', EntityType::class, [
                'class' => Especes::class,
                'choice_label' => 'id',
            ])
            ->add('origine', EntityType::class, [
                'class' => Origines::class,
                'choice_label' => 'id',
            ])
            ->add('menu', EntityType::class, [
                'class' => Menus::class,
                'choice_label' => 'id',
            ])
            ->add('cage', EntityType::class, [
                'class' => Cages::class,
                'choice_label' => 'id',
            ])
            ->add('parents', EntityType::class, [
                'class' => Parents::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
            ->add('enfants', EntityType::class, [
                'class' => Enfants::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
            ->add('employes', EntityType::class, [
                'class' => Employes::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
            ->add('adoptants', EntityType::class, [
                'class' => Adoptants::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Animals::class,
        ]);
    }
}
