<?php

namespace App\DataFixtures;

use App\Entity\Ordres;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class OrdresFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        for ($i = 0; $i < 10; $i++) {
            $ordres = new Ordres;
            $ordres->setNom("ordres {$i}");
            $manager->persist($ordres);
        }
        $manager->flush();
    }
}
