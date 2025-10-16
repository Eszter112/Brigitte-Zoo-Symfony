<?php

namespace App\DataFixtures;

use App\Entity\Origines;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class OriginesFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        for ($i = 0; $i < 10; $i++) {
            $origine = new Origines;
            $origine->setNom("origine {$i}");
            $manager->persist($origine);
        }

        $manager->flush();
    }
}
