<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_vol_siege', columns: ['vol_id', 'siege'])]
#[ORM\UniqueConstraint(name: 'uniq_vol_passager', columns: ['vol_id', 'passager_id'])]
#[UniqueEntity(fields: ['vol', 'siege'], message: 'Ce siège est déjà réservé sur ce vol.', errorPath: 'siege')]
#[UniqueEntity(fields: ['vol', 'passager'], message: 'Ce passager a déjà une réservation sur ce vol.', errorPath: 'passager')]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull]
    private ?Vol $vol = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez un passager.')]
    private ?Passager $passager = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Le numéro de siège est obligatoire.')]
    #[Assert\Positive(message: 'Le siège doit être supérieur à 0.')]
    private ?int $siege = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateReservation = null;

    public function __construct()
    {
        $this->dateReservation = new \DateTimeImmutable();
    }

    /**
     * Règles R9 et R7 (plage de sièges). Les règles "siège déjà pris" (R7) et
     * "passager déjà sur ce vol" (R8) sont gérées par les UniqueEntity ci-dessus.
     */
    #[Assert\Callback]
    public function validerRegles(ExecutionContextInterface $context): void
    {
        if ($this->vol === null) {
            return;
        }

        // R9 : on ne réserve pas un vol qui a déjà décollé
        if ($this->id === null && $this->vol->getDateDepart() !== null && $this->vol->getDateDepart() <= new \DateTimeImmutable()) {
            $context->buildViolation('Ce vol a déjà décollé : les réservations sont closes.')
                ->atPath('passager')
                ->addViolation();
        }

        // R7 : le siège doit exister dans l'avion (entre 1 et la capacité)
        $capacite = $this->vol->getAvion()?->getCapacite();
        if ($capacite !== null && $this->siege !== null && $this->siege > $capacite) {
            $context->buildViolation('Le siège doit être compris entre 1 et {{ capacite }}.')
                ->setParameter('{{ capacite }}', (string) $capacite)
                ->atPath('siege')
                ->addViolation();
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVol(): ?Vol
    {
        return $this->vol;
    }

    public function setVol(?Vol $vol): static
    {
        $this->vol = $vol;

        return $this;
    }

    public function getPassager(): ?Passager
    {
        return $this->passager;
    }

    public function setPassager(?Passager $passager): static
    {
        $this->passager = $passager;

        return $this;
    }

    public function getSiege(): ?int
    {
        return $this->siege;
    }

    public function setSiege(int $siege): static
    {
        $this->siege = $siege;

        return $this;
    }

    public function getDateReservation(): ?\DateTimeImmutable
    {
        return $this->dateReservation;
    }

    public function setDateReservation(\DateTimeImmutable $dateReservation): static
    {
        $this->dateReservation = $dateReservation;

        return $this;
    }
}
