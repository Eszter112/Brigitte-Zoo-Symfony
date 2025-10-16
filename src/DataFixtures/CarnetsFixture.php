<?php

namespace App\DataFixtures;

use App\Entity\Carnets;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CarnetsFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        for ($i = 1; $i <= 5; $i++) {
            $carnet = new Carnets();
            $carnet->setProchaineVaccination(new \DateTime("+{$i} months"));


            $manager->persist($carnet);
        }
        $manager->flush();
    }
}
