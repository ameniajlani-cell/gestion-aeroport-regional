<?php

namespace App\Repository;

use App\Entity\Reservation;
use App\Entity\Vol;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    /**
     * Les réservations d'un vol, avec passager et passeport chargés d'un coup (JOIN),
     * triées par numéro de siège.
     *
     * @return Reservation[]
     */
    public function findParVol(Vol $vol): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.passager', 'p')->addSelect('p')
            ->innerJoin('p.passeport', 'pp')->addSelect('pp')
            ->where('r.vol = :vol')
            ->setParameter('vol', $vol)
            ->orderBy('r.siege', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
