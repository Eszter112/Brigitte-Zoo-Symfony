<?php

namespace App\Entity;

use App\Repository\MenusRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MenusRepository::class)]
class Menus
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'integer', options: ['default' => 0])]
    private ?int $viande = null;

    #[ORM\Column(type: 'integer', options: ['default' => 0])]
    private ?int $legume = null;

    /**
     * @var Collection<int, Employes>
     */
    #[ORM\OneToMany(targetEntity: Employes::class, mappedBy: 'menus')]
    private Collection $employe;

    public function __construct()
    {
        $this->employe = new ArrayCollection();
        $this->animals = new ArrayCollection();
    }
      /**
     * @var Collection<int, Animals>
     */
    #[ORM\OneToMany(targetEntity: Animals::class, mappedBy: 'menu')]
    private Collection $animals;
  
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getViande(): ?int
    {
        return $this->viande;
    }

    public function setViande(int $viande): static
    {
        $this->viande = $viande;

        return $this;
    }

    public function getLegume(): ?int
    {
        return $this->legume;
    }

    public function setLegume(int $legume): static
    {
        $this->legume = $legume;

        return $this;
    }

    /**
     * @return Collection<int, Employes>
     */
    public function getEmploye(): Collection
    {
        return $this->employe;
    }

     public function addEmploye(Employes $employe): static
    {
        if (!$this->employe->contains($employe)) {
            $this->employe->add($employe);
            $employe->setMenus($this);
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
            $animal->setMenu($this);
        }

        return $this;
    }

    public function removeEmploye(Employes $employe): static
    {
        if ($this->employe->removeElement($employe)) {
            // set the owning side to null (unless already changed)
            if ($employe->getMenus() === $this) {
                $employe->setMenus(null);
            }
        }

        return $this;
    }

     public function removeAnimal(Animals $animal): static
    {
        if ($this->animals->removeElement($animal)) {
            // set the owning side to null (unless already changed)
            if ($animal->getMenu() === $this) {
                $animal->setMenu(null);
            }
        }

        return $this;
    }
}
