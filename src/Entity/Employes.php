<?php

namespace App\Entity;

use App\Repository\EmployesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployesRepository::class)]
class Employes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    private ?string $prenom = null;

    #[ORM\ManyToOne(inversedBy: 'employe')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Menus $menus = null;
  
    /**
     * @var Collection<int, Allees>
     */
    #[ORM\OneToMany(targetEntity: Allees::class, mappedBy: 'employe')]
    private Collection $allees;

    #[ORM\ManyToOne(inversedBy: 'employes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Adresses $adresse = null;

    #[ORM\ManyToOne(inversedBy: 'employes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Postes $poste = null;

    /**
     * @var Collection<int, Animals>
     */
    #[ORM\ManyToMany(targetEntity: Animals::class, mappedBy: 'employes')]
    private Collection $animals;

    /**
     * @var Collection<int, Cages>
     */
    #[ORM\ManyToMany(targetEntity: Cages::class, inversedBy: 'employes')]
    private Collection $cages;

    public function __construct()
    {
        $this->allees = new ArrayCollection();
        $this->animals = new ArrayCollection();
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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getMenus(): ?Menus
    {
        return $this->menus;
    }

    public function setMenus(?Menus $menus): static
    {
        $this->menus = $menus;

        return $this;
    }
  
    /**
     * @return Collection<int, Allees>
     */
    public function getAllees(): Collection
    {
        return $this->allees;
    }

    public function addAllee(Allees $allee): static
    {
        if (!$this->allees->contains($allee)) {
            $this->allees->add($allee);
            $allee->setEmploye($this);
        }

        return $this;
    }

    public function removeAllee(Allees $allee): static
    {
        if ($this->allees->removeElement($allee)) {
            // set the owning side to null (unless already changed)
            if ($allee->getEmploye() === $this) {
                $allee->setEmploye(null);
            }
        }

        return $this;
    }

    public function getAdresse(): ?Adresses
    {
        return $this->adresse;
    }

    public function setAdresse(?Adresses $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getPoste(): ?Postes
    {
        return $this->poste;
    }

    public function setPoste(?Postes $poste): static
    {
        $this->poste = $poste;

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
            $animal->addEmploye($this);
        }

        return $this;
    }

    public function removeAnimal(Animals $animal): static
    {
        if ($this->animals->removeElement($animal)) {
            $animal->removeEmploye($this);
        }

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
        }

        return $this;
    }

    public function removeCage(Cages $cage): static
    {
        $this->cages->removeElement($cage);

        return $this;
    }
}
