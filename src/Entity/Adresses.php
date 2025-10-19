<?php

namespace App\Entity;

use App\Repository\AdressesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdressesRepository::class)]
class Adresses
{


    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $rueEtNumero = null;

    #[ORM\Column(length: 50)]
    private ?string $ville = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $codePostal = null;

    /**
     * @var Collection<int, Employes>
     */
    #[ORM\OneToMany(targetEntity: Employes::class, mappedBy: 'adresse')]
    private Collection $employes;

    /**
     * @var Collection<int, Adoptants>
     */
    #[ORM\OneToMany(targetEntity: Adoptants::class, mappedBy: 'adresse')]
    private Collection $adoptants;

    public function __construct()
    {
        $this->employes = new ArrayCollection();
        $this->adoptants = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRueEtNumero(): ?string
    {
        return $this->rueEtNumero;
    }

    public function setRueEtNumero(?string $rueEtNumero): static
    {
        $this->rueEtNumero = $rueEtNumero;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(?string $codePostal): static
    {
        $this->codePostal = $codePostal;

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
            $employe->setAdresse($this);
        }

        return $this;
    }

    public function removeEmploye(Employes $employe): static
    {
        if ($this->employes->removeElement($employe)) {
            // set the owning side to null (unless already changed)
            if ($employe->getAdresse() === $this) {
                $employe->setAdresse(null);
            }
        }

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
            $adoptant->setAdresse($this);
        }

        return $this;
    }

    public function removeAdoptant(Adoptants $adoptant): static
    {
        if ($this->adoptants->removeElement($adoptant)) {
            // set the owning side to null (unless already changed)
            if ($adoptant->getAdresse() === $this) {
                $adoptant->setAdresse(null);
            }
        }

        return $this;
    }
}
