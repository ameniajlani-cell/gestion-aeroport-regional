<?php

namespace App\Entity;

use App\Enum\StatutAvion;
use App\Repository\VolRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: VolRepository::class)]
#[UniqueEntity(fields: ['numeroVol'], message: 'Ce numéro de vol existe déjà.')]
class Vol
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10, unique: true)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    #[Assert\Length(max: 10)]
    private ?string $numeroVol = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez une compagnie.')]
    private ?Compagnie $compagnie = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez un avion.')]
    private ?Avion $avion = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Ce champ est obligatoire.')]
    private ?string $destination = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La date et l\'heure de départ sont obligatoires.')]
    private ?\DateTimeImmutable $dateDepart = null;

    public function __toString(): string
    {
        return $this->numeroVol;
    }

    /**
     * Règles métier R1, R2 et R3 (ne nécessitent pas la base de données).
     * R4 (avion déjà pris) est dans VolType car elle a besoin d'une requête.
     */
    #[Assert\Callback]
    public function validerRegles(ExecutionContextInterface $context): void
    {
        // R1 : l'avion doit être actif
        if ($this->avion !== null && $this->avion->getStatut() !== StatutAvion::Actif) {
            $context->buildViolation('Cet avion n\'est pas disponible (statut : {{ statut }}).')
                ->setParameter('{{ statut }}', mb_strtolower((string) $this->avion->getStatut()?->label()))
                ->atPath('avion')
                ->addViolation();
        }

        // R2 : l'avion doit appartenir à la compagnie choisie
        if ($this->avion !== null && $this->compagnie !== null
            && $this->avion->getCompagnie()?->getId() !== $this->compagnie->getId()) {
            $context->buildViolation('Cet avion appartient à {{ proprietaire }}, pas à {{ choisie }}.')
                ->setParameter('{{ proprietaire }}', (string) $this->avion->getCompagnie()?->getNom())
                ->setParameter('{{ choisie }}', (string) $this->compagnie->getNom())
                ->atPath('avion')
                ->addViolation();
        }

        // R3 : un NOUVEAU vol doit partir dans le futur (pas de contrôle en modification)
        if ($this->id === null && $this->dateDepart !== null && $this->dateDepart <= new \DateTimeImmutable()) {
            $context->buildViolation('La date de départ doit être dans le futur.')
                ->atPath('dateDepart')
                ->addViolation();
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroVol(): ?string
    {
        return $this->numeroVol;
    }

    public function setNumeroVol(string $numeroVol): static
    {
        $this->numeroVol = $numeroVol;

        return $this;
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

    public function getAvion(): ?Avion
    {
        return $this->avion;
    }

    public function setAvion(?Avion $avion): static
    {
        $this->avion = $avion;

        return $this;
    }

    public function getDestination(): ?string
    {
        return $this->destination;
    }

    public function setDestination(string $destination): static
    {
        $this->destination = $destination;

        return $this;
    }

    public function getDateDepart(): ?\DateTimeImmutable
    {
        return $this->dateDepart;
    }

    public function setDateDepart(\DateTimeImmutable $dateDepart): static
    {
        $this->dateDepart = $dateDepart;

        return $this;
    }
}
