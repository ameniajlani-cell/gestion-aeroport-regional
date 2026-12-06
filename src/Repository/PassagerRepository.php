<?php

namespace App\Repository;

use App\Entity\Passager;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Passager>
 */
class PassagerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Passager::class);
    }

    /**
     * Tous les passagers avec leur passeport (JOIN 1-1), triés par nom puis prénom.
     *
     * @return Passager[]
     */
    public function findAllAvecPasseport(): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.passeport', 'pp')
            ->addSelect('pp')
            ->orderBy('p.nom', 'ASC')
            ->addOrderBy('p.prenom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
