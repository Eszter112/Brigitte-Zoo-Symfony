<?php

namespace App\Form;

use App\Entity\Adoptants;
use App\Entity\Adresses;
use App\Entity\Animals;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AdoptantsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('prenom')
            ->add('adresse', EntityType::class, [
                'class' => Adresses::class,
                'choice_label' => 'id',
            ])
            ->add('animals', EntityType::class, [
                'class' => Animals::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Adoptants::class,
        ]);
    }
}
