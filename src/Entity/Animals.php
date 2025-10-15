<?php

namespace App\Entity;

use App\Repository\AnimalsRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\Sexe;

#[ORM\Entity(repositoryClass: AnimalsRepository::class)]
class Animals
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    private ?string $race = null;

    #[ORM\Column(length: 255, enumType: Sexe::class)]
    private ?Sexe $sexe = null;

    #[ORM\Column]
    private ?\DateTime $dateNaissance = null;

    #[ORM\Column]
    private ?\DateTime $dateArrivee = null;

    #[ORM\Column(options: ['default' => 0])]
    private ?bool $domestique = null;

    #[ORM\OneToOne(mappedBy: 'animal', cascade: ['persist', 'remove'])]
    private ?Carnets $carnets = null;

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

    public function getRace(): ?string
    {
        return $this->race;
    }

    public function setRace(string $race): static
    {
        $this->race = $race;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(Sexe $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    public function getDateNaissance(): ?\DateTime
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(\DateTime $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    public function getDateArrivee(): ?\DateTime
    {
        return $this->dateArrivee;
    }

    public function setDateArrivee(\DateTime $dateArrivee): static
    {
        $this->dateArrivee = $dateArrivee;

        return $this;
    }

    public function isDomestique(): ?bool
    {
        return $this->domestique;
    }

    public function setDomestique(bool $domestique): static
    {
        $this->domestique = $domestique;

        return $this;
    }

    public function getCarnets(): ?Carnets
    {
        return $this->carnets;
    }

    public function setCarnets(Carnets $carnets): static
    {
        // set the owning side of the relation if necessary
        if ($carnets->getAnimal() !== $this) {
            $carnets->setAnimal($this);
        }

        $this->carnets = $carnets;

        return $this;
    }
}
