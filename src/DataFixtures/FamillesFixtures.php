<?php

namespace App\DataFixtures;

use App\Entity\Familles;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FamillesFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        for ($i = 0; $i < 10; $i++) {
            $famille = new Familles();
            $famille->setNom("famille {$i}");
            $manager->persist($famille);
        }

        $manager->flush();
    }
}
