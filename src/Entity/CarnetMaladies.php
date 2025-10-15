<?php

namespace App\Entity;

use App\Repository\CarnetMaladiesRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CarnetMaladiesRepository::class)]
class CarnetMaladies
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateContraction = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateContraction(): ?\DateTime
    {
        return $this->dateContraction;
    }

    public function setDateContraction(\DateTime $dateContraction): static
    {
        $this->dateContraction = $dateContraction;

        return $this;
    }
}
