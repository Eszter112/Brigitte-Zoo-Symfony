<?php

namespace App\Entity;

use App\Repository\MaladiesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: MaladiesRepository::class)]
class Maladies
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[UniqueEntity(fields: ['nom'])]
    #[ORM\Column(length: 100, unique: true)]
    private ?string $nom = null;

    /**
     * @var Collection<int, CarnetMaladies>
     */
    #[ORM\OneToMany(targetEntity: CarnetMaladies::class, mappedBy: 'maladie')]
    private Collection $carnetMaladies;

    public function __construct()
    {
        $this->carnetMaladies = new ArrayCollection();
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
     * @return Collection<int, CarnetMaladies>
     */
    public function getCarnetMaladies(): Collection
    {
        return $this->carnetMaladies;
    }

    public function addCarnetMalady(CarnetMaladies $carnetMalady): static
    {
        if (!$this->carnetMaladies->contains($carnetMalady)) {
            $this->carnetMaladies->add($carnetMalady);
            $carnetMalady->setMaladie($this);
        }

        return $this;
    }

    public function removeCarnetMalady(CarnetMaladies $carnetMalady): static
    {
        if ($this->carnetMaladies->removeElement($carnetMalady)) {
            // set the owning side to null (unless already changed)
            if ($carnetMalady->getMaladie() === $this) {
                $carnetMalady->setMaladie(null);
            }
        }

        return $this;
    }
}
