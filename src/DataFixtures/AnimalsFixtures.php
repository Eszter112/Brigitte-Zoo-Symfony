<?php

namespace App\DataFixtures;


use App\Enum\Sexe;
use App\Entity\Animals;
use App\Entity\Classes;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AnimalsFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {


        // $product = new Product();
        // $manager->persist($product);
        for ($i = 0; $i < 10; $i++) {
            $animal = new Animals;
            $animal->setNom("animal {$i}");
            $animal->setRace(true);
            $animal->setSexe(Sexe::M);
            $animal->setDateNaissance(new \DateTime("+{$i} months"));
            $animal->setDateArrivee(new \DateTime("+{$i} months"));
            $animal->setDomestique(true);
            $animal->setClasse($classe);


            $manager->persist($animal);
        }
        $manager->flush();
    }
}
