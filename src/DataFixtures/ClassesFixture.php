<?php

namespace App\DataFixtures;

use App\Entity\Classes;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ClassesFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        for ($i = 0; $i < 10; $i++) {
            $classe = new Classes;
            $classe->setNom("classe {$i}");
            $classe->setAdobtable(true);

            $manager->persist($classe);
        }
        // $product = new Product();
        // $manager->persist($product);

        $manager->flush();
    }
}
