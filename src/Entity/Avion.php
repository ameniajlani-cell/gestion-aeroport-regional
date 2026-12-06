<?php

namespace App\Entity;

use App\Enum\StatutAvion;
use App\Repository\AvionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AvionRepository::class)]
#[UniqueEntity(fields: ['immatriculation'], message: 'Cette immatriculation existe déjà.')]
class Avion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez une compagnie.')]
    private ?Compagnie $compagnie = null;

    #[ORM\Column(length: 20, unique: true)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 20)]
    private ?string $immatriculation = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    private ?string $modele = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La capacité est obligatoire.')]
    #[Assert\Range(min: 1, max: 1000, notInRangeMessage: 'La capacité doit être comprise entre {{ min }} et {{ max }} places.')]
    private ?int $capacite = null;

    #[ORM\Column(length: 20, enumType: StatutAvion::class)]
    private ?StatutAvion $statut = StatutAvion::Actif;

    public function __toString(): string
    {
        return $this->immatriculation . ' (' . $this->modele . ')';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompagnie(): ?Compagnie
    {
        return $this->compagnie;
    }

    public function setCompagnie(?Compagnie $compagnie): static
    {
        $this->compagnie = $compagnie;

        return $this;
    }

    public function getImmatriculation(): ?string
    {
        return $this->immatriculation;
    }

    public function setImmatriculation(string $immatriculation): static
    {
        $this->immatriculation = $immatriculation;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getCapacite(): ?int
    {
        return $this->capacite;
    }

    public function setCapacite(int $capacite): static
    {
        $this->capacite = $capacite;

        return $this;
    }

    public function getStatut(): ?StatutAvion
    {
        return $this->statut;
    }

    public function setStatut(StatutAvion $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
}
