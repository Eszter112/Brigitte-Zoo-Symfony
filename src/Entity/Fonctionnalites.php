<?php

namespace App\Entity;

use App\Repository\FonctionnalitesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: FonctionnalitesRepository::class)]
class Fonctionnalites
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[UniqueEntity(fields: ['nom'])]
    #[ORM\Column(length: 255, unique: true)]
    private ?string $nom = null;

    /**
     * @var Collection<int, Cages>
     */
    #[ORM\OneToMany(targetEntity: Cages::class, mappedBy: 'fonctionnalite')]
    private Collection $cages;

    public function __construct()
    {
        $this->cages = new ArrayCollection();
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
            $cage->setFonctionnalite($this);
        }

        return $this;
    }

    public function removeCage(Cages $cage): static
    {
        if ($this->cages->removeElement($cage)) {
            // set the owning side to null (unless already changed)
            if ($cage->getFonctionnalite() === $this) {
                $cage->setFonctionnalite(null);
            }
        }

        return $this;
    }
}
