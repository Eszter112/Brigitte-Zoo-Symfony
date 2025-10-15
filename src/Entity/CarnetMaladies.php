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

    #[ORM\ManyToOne(inversedBy: 'carnetMaladies')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Carnets $carnet = null;

    #[ORM\ManyToOne(inversedBy: 'carnetMaladies')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Maladies $maladie = null;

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

    public function getCarnet(): ?Carnets
    {
        return $this->carnet;
    }

    public function setCarnet(?Carnets $carnet): static
    {
        $this->carnet = $carnet;

        return $this;
    }

    public function getMaladie(): ?Maladies
    {
        return $this->maladie;
    }

    public function setMaladie(?Maladies $maladie): static
    {
        $this->maladie = $maladie;

        return $this;
    }
}
