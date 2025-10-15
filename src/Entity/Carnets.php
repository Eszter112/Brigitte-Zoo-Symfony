<?php

namespace App\Entity;

use App\Repository\CarnetsRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CarnetsRepository::class)]
class Carnets
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;



    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $prochaineVaccination = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getProchaineVaccination(): ?\DateTime
    {
        return $this->prochaineVaccination;
    }

    public function setProchaineVaccination(?\DateTime $prochaineVaccination): static
    {
        $this->prochaineVaccination = $prochaineVaccination;

        return $this;
    }
}
