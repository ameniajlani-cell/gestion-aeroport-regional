<?php

namespace App\Entity;

use App\Repository\PasseportRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PasseportRepository::class)]
#[UniqueEntity(fields: ['numero'], message: 'Ce numéro de passeport existe déjà.')]
class Passeport
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 20)]
    private ?string $numero = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    private ?string $paysEmission = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: 'La date d\'expiration est obligatoire.')]
    #[Assert\GreaterThan('today', message: 'Le passeport doit être encore valide.')]
    private ?\DateTimeImmutable $dateExpiration = null;

    public function __toString(): string
    {
        return $this->numero;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getPaysEmission(): ?string
    {
        return $this->paysEmission;
    }

    public function setPaysEmission(string $paysEmission): static
    {
        $this->paysEmission = $paysEmission;

        return $this;
    }

    public function getDateExpiration(): ?\DateTimeImmutable
    {
        return $this->dateExpiration;
    }

    public function setDateExpiration(\DateTimeImmutable $dateExpiration): static
    {
        $this->dateExpiration = $dateExpiration;

        return $this;
    }
}
