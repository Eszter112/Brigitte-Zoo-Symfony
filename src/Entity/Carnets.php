<?php

namespace App\Entity;

use App\Repository\CarnetsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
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

    #[ORM\OneToOne(inversedBy: 'carnets', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false, unique: true)]
    private ?Animals $animal = null;

    /**
     * @var Collection<int, CarnetVaccins>
     */
    #[ORM\OneToMany(targetEntity: CarnetVaccins::class, mappedBy: 'carnet')]
    private Collection $carnetVaccins;

    /**
     * @var Collection<int, CarnetMaladies>
     */
    #[ORM\OneToMany(targetEntity: CarnetMaladies::class, mappedBy: 'carnet')]
    private Collection $carnetMaladies;

    public function __construct()
    {
        $this->carnetVaccins = new ArrayCollection();
        $this->carnetMaladies = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getAnimal(): ?Animals
    {
        return $this->animal;
    }
  
    public function getProchaineVaccination(): ?\DateTime
    {
        return $this->animal;
    }

    public function setAnimal(Animals $animal): static
    {
        $this->animal = $animal;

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
            $carnetVaccin->setCarnet($this);
        }

        return $this;
    }

    public function removeCarnetVaccin(CarnetVaccins $carnetVaccin): static
    {
        if ($this->carnetVaccins->removeElement($carnetVaccin)) {
            // set the owning side to null (unless already changed)
            if ($carnetVaccin->getCarnet() === $this) {
                $carnetVaccin->setCarnet(null);
            }
        }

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
            $carnetMalady->setCarnet($this);
        }

        return $this;
    }

    public function removeCarnetMalady(CarnetMaladies $carnetMalady): static
    {
        if ($this->carnetMaladies->removeElement($carnetMalady)) {
            // set the owning side to null (unless already changed)
            if ($carnetMalady->getCarnet() === $this) {
                $carnetMalady->setCarnet(null);
            }
        }

        return $this;
    }
}
