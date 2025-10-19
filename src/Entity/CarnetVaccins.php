<?php

namespace App\Entity;

use App\Repository\CarnetVaccinsRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CarnetVaccinsRepository::class)]
class CarnetVaccins
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateVaccination = null;

    #[ORM\ManyToOne(inversedBy: 'carnetVaccins')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Carnets $carnet = null;

    #[ORM\ManyToOne(inversedBy: 'carnetVaccins')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Vaccins $vaccin = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateVaccination(): ?\DateTime
    {
        return $this->dateVaccination;
    }

    public function setDateVaccination(\DateTime $dateVaccination): static
    {
        $this->dateVaccination = $dateVaccination;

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

    public function getVaccin(): ?Vaccins
    {
        return $this->vaccin;
    }

    public function setVaccin(?Vaccins $vaccin): static
    {
        $this->vaccin = $vaccin;

        return $this;
    }
}
