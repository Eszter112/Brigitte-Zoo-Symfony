<?php

namespace App\Entity;

use App\Repository\ClassesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;


#[ORM\Entity(repositoryClass: ClassesRepository::class)]
class Classes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[UniqueEntity(fields: ['nom'])]
    #[ORM\Column(length: 50, unique: true)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?bool $adobtable = null;

    /**
     * @var Collection<int, Vaccins>
     */
    #[ORM\OneToMany(targetEntity: Vaccins::class, mappedBy: 'classe', orphanRemoval: true)]
    private Collection $vaccins;

    public function __construct()
    {
        $this->vaccins = new ArrayCollection();
    }
  
    /**
     * @var Collection<int, Animals>
     */
    #[ORM\OneToMany(targetEntity: Animals::class, mappedBy: 'classe')]
    private Collection $animals;

    public function __construct()
    {
        $this->animals = new ArrayCollection();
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

    public function isAdobtable(): ?bool
    {
        return $this->adobtable;
    }

    public function setAdobtable(bool $adobtable): static
    {
        $this->adobtable = $adobtable;

        return $this;
    }

    /**
     * @return Collection<int, Vaccins>
     */
    public function getVaccins(): Collection
    {
        return $this->vaccins;
    }

      public function addVaccin(Vaccins $vaccin): static
    {
        if (!$this->vaccins->contains($vaccin)) {
            $this->vaccins->add($vaccin);
            $vaccin->setClasse($this);
        }

        return $this;
    }
     
     /**
     * @return Collection<int, Animals>
     */
    public function getAnimals(): Collection
    {
        return $this->animals;
    }

    public function addAnimal(Animals $animal): static
    {
        if (!$this->animals->contains($animal)) {
            $this->animals->add($animal);
            $animal->setClasse($this);
        }

        return $this;
    }

    public function removeVaccin(Vaccins $vaccin): static
    {
        if ($this->vaccins->removeElement($vaccin)) {
            // set the owning side to null (unless already changed)
            if ($vaccin->getClasse() === $this) {
                $vaccin->setClasse(null);
            }
        }

        return $this;
    }
    
    public function removeAnimal(Animals $animal): static
    {
        if ($this->animals->removeElement($animal)) {
            // set the owning side to null (unless already changed)
            if ($animal->getClasse() === $this) {
                $animal->setClasse(null);
            }
        }

        return $this;
    }
}
