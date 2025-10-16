<?php

namespace App\DataFixtures;

use App\Entity\Especes;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EspecesFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        for ($i = 0; $i < 10; $i++) {
            $espece = new Especes();
            $espece->setNom("Espece {$i}");
            $manager->persist($espece);
        }
        $manager->flush();
    }
}
