<?php

namespace App\Entity;

use App\Repository\MenusRepository;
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
}
