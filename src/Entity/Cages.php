<?php

namespace App\Entity;

use App\Repository\CagesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CagesRepository::class)]
class Cages
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'cages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Allees $allee = null;

    #[ORM\ManyToOne(inversedBy: 'cages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Fonctionnalites $fonctionnalite = null;

    /**
     * @var Collection<int, Animals>
     */
    #[ORM\OneToMany(targetEntity: Animals::class, mappedBy: 'cage')]
    private Collection $animals;

    /**
     * @var Collection<int, Employes>
     */
    #[ORM\ManyToMany(targetEntity: Employes::class, mappedBy: 'cages')]
    private Collection $employes;

    public function __construct()
    {
        $this->animals = new ArrayCollection();
        $this->employes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAllee(): ?Allees
    {
        return $this->allee;
    }

    public function setAllee(?Allees $allee): static
    {
        $this->allee = $allee;

        return $this;
    }

    public function getFonctionnalite(): ?Fonctionnalites
    {
        return $this->fonctionnalite;
    }

    public function setFonctionnalite(?Fonctionnalites $fonctionnalite): static
    {
        $this->fonctionnalite = $fonctionnalite;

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
            $animal->setCage($this);
        }

        return $this;
    }

    public function removeAnimal(Animals $animal): static
    {
        if ($this->animals->removeElement($animal)) {
            // set the owning side to null (unless already changed)
            if ($animal->getCage() === $this) {
                $animal->setCage(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Employes>
     */
    public function getEmployes(): Collection
    {
        return $this->employes;
    }

    public function addEmploye(Employes $employe): static
    {
        if (!$this->employes->contains($employe)) {
            $this->employes->add($employe);
            $employe->addCage($this);
        }

        return $this;
    }

    public function removeEmploye(Employes $employe): static
    {
        if ($this->employes->removeElement($employe)) {
            $employe->removeCage($this);
        }

        return $this;
    }
}
