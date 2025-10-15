<?php

namespace App\Entity;

use App\Repository\AlleesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AlleesRepository::class)]
class Allees
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Cages>
     */
    #[ORM\OneToMany(targetEntity: Cages::class, mappedBy: 'allee')]
    private Collection $cages;

    #[ORM\ManyToOne(inversedBy: 'allees')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Employes $employe = null;

    public function __construct()
    {
        $this->cages = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Cages>
     */
    public function getCages(): Collection
    {
        return $this->cages;
    }

    public function addCage(Cages $cage): static
    {
        if (!$this->cages->contains($cage)) {
            $this->cages->add($cage);
            $cage->setAllee($this);
        }

        return $this;
    }

    public function removeCage(Cages $cage): static
    {
        if ($this->cages->removeElement($cage)) {
            // set the owning side to null (unless already changed)
            if ($cage->getAllee() === $this) {
                $cage->setAllee(null);
            }
        }

        return $this;
    }

    public function getEmploye(): ?Employes
    {
        return $this->employe;
    }

    public function setEmploye(?Employes $employe): static
    {
        $this->employe = $employe;

        return $this;
    }
}
