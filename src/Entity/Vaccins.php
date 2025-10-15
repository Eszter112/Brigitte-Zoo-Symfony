<?php

namespace App\Entity;

use App\Repository\VaccinsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: VaccinsRepository::class)]
class Vaccins
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[UniqueEntity(fields: ['nom'])]
    #[ORM\Column(length: 100, unique: true)]
    private ?string $nom = null;

    #[ORM\ManyToOne(inversedBy: 'vaccins')]
    #[ORM\JoinColumn(nullable: false, unique: true)]
    private ?Classes $classe = null;

    /**
     * @var Collection<int, CarnetVaccins>
     */
    #[ORM\OneToMany(targetEntity: CarnetVaccins::class, mappedBy: 'vaccin')]
    private Collection $carnetVaccins;

    public function __construct()
    {
        $this->carnetVaccins = new ArrayCollection();
    }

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

    public function getClasse(): ?Classes
    {
        return $this->classe;
    }

    public function setClasse(?Classes $classe): static
    {
        $this->classe = $classe;

        return $this;
    }

    /**
     * @return Collection<int, CarnetVaccins>
     */
    public function getCarnetVaccins(): Collection
    {
        return $this->carnetVaccins;
    }

    public function addCarnetVaccin(CarnetVaccins $carnetVaccin): static
    {
        if (!$this->carnetVaccins->contains($carnetVaccin)) {
            $this->carnetVaccins->add($carnetVaccin);
            $carnetVaccin->setVaccin($this);
        }

        return $this;
    }

    public function removeCarnetVaccin(CarnetVaccins $carnetVaccin): static
    {
        if ($this->carnetVaccins->removeElement($carnetVaccin)) {
            // set the owning side to null (unless already changed)
            if ($carnetVaccin->getVaccin() === $this) {
                $carnetVaccin->setVaccin(null);
            }
        }

        return $this;
    }
}
