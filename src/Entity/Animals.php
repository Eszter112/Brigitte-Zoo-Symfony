<?php

namespace App\Entity;

use App\Repository\AnimalsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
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
    #[ORM\ManyToOne(inversedBy: 'animals')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Classes $classe = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ordres $ordre = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Familles $famille = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Especes $espece = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    private ?Origines $origine = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Menus $menu = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cages $cage = null;

    /**
     * @var Collection<int, Parents>
     */
    #[ORM\ManyToMany(targetEntity: Parents::class, inversedBy: 'animals')]
    private Collection $parents;

    /**
     * @var Collection<int, Enfants>
     */
    #[ORM\ManyToMany(targetEntity: Enfants::class, inversedBy: 'animals')]
    private Collection $enfants;

    /**
     * @var Collection<int, Employes>
     */
    #[ORM\ManyToMany(targetEntity: Employes::class, inversedBy: 'animals')]
    private Collection $employes;

    /**
     * @var Collection<int, Adoptants>
     */
    #[ORM\ManyToMany(targetEntity: Adoptants::class, mappedBy: 'animals')]
    private Collection $adoptants;

    public function __construct()
    {
        $this->parents = new ArrayCollection();
        $this->enfants = new ArrayCollection();
        $this->employes = new ArrayCollection();
        $this->adoptants = new ArrayCollection();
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
        return $this->sexe->name;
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

    public function getClasse(): ?Classes
    {
        return $this->classe;
    }

    public function setClasse(?Classes $classe): static
    {
        $this->classe = $classe;

        return $this;
    }

    public function getOrdre(): ?Ordres
    {
        return $this->ordre;
    }

    public function setOrdre(?Ordres $ordre): static
    {
        $this->ordre = $ordre;

        return $this;
    }

    public function getFamille(): ?Familles
    {
        return $this->famille;
    }

    public function setFamille(?Familles $famille): static
    {
        $this->famille = $famille;

        return $this;
    }

    public function getEspece(): ?Especes
    {
        return $this->espece;
    }

    public function setEspece(?Especes $espece): static
    {
        $this->espece = $espece;

        return $this;
    }

    public function getOrigine(): ?Origines
    {
        return $this->origine;
    }

    public function setOrigine(?Origines $origine): static
    {
        $this->origine = $origine;

        return $this;
    }

    public function getMenu(): ?Menus
    {
        return $this->menu;
    }

    public function setMenu(?Menus $menu): static
    {
        $this->menu = $menu;

        return $this;
    }

    public function getCage(): ?Cages
    {
        return $this->cage;
    }

    public function setCage(?Cages $cage): static
    {
        $this->cage = $cage;

        return $this;
    }

    /**
     * @return Collection<int, Parents>
     */
    public function getParents(): Collection
    {
        return $this->parents;
    }

    public function addParent(Parents $parent): static
    {
        if (!$this->parents->contains($parent)) {
            $this->parents->add($parent);
        }

        return $this;
    }

    public function removeParent(Parents $parent): static
    {
        $this->parents->removeElement($parent);

        return $this;
    }

    /**
     * @return Collection<int, Enfants>
     */
    public function getEnfants(): Collection
    {
        return $this->enfants;
    }

    public function addEnfant(Enfants $enfant): static
    {
        if (!$this->enfants->contains($enfant)) {
            $this->enfants->add($enfant);
        }

        return $this;
    }

    public function removeEnfant(Enfants $enfant): static
    {
        $this->enfants->removeElement($enfant);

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
        }

        return $this;
    }

    public function removeEmploye(Employes $employe): static
    {
        $this->employes->removeElement($employe);

        return $this;
    }

    /**
     * @return Collection<int, Adoptants>
     */
    public function getAdoptants(): Collection
    {
        return $this->adoptants;
    }

    public function addAdoptant(Adoptants $adoptant): static
    {
        if (!$this->adoptants->contains($adoptant)) {
            $this->adoptants->add($adoptant);
            $adoptant->addAnimal($this);
        }

        return $this;
    }

    public function removeAdoptant(Adoptants $adoptant): static
    {
        if ($this->adoptants->removeElement($adoptant)) {
            $adoptant->removeAnimal($this);
        }
        return $this;
    }
}
