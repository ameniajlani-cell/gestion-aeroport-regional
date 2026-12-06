<?php

namespace App\Entity;

use App\Repository\CompagnieRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CompagnieRepository::class)]
#[UniqueEntity(fields: ['nom'], message: 'Cette compagnie existe déjà.')]
#[UniqueEntity(fields: ['codeIata'], message: 'Ce code IATA est déjà utilisé.')]
class Compagnie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 2, unique: true)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Regex(pattern: '/^[A-Z0-9]{2}$/', message: 'Le code IATA compte 2 caractères (lettres majuscules ou chiffres).')]
    private ?string $codeIata = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    private ?string $pays = null;

    public function __toString(): string
    {
        return $this->nom . ' (' . $this->codeIata . ')';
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

    public function getCodeIata(): ?string
    {
        return $this->codeIata;
    }

    public function setCodeIata(string $codeIata): static
    {
        $this->codeIata = $codeIata;

        return $this;
    }

    public function getPays(): ?string
    {
        return $this->pays;
    }

    public function setPays(string $pays): static
    {
        $this->pays = $pays;

        return $this;
    }
}
