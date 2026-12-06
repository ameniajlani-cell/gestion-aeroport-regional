<?php

namespace App\Repository;

use App\Entity\Avion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Avion>
 */
class AvionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Avion::class);
    }

    /**
     * Tous les avions avec leur compagnie, chargés en UNE seule requête (JOIN),
     * triés par compagnie puis par immatriculation.
     *
     * @return Avion[]
     */
    public function findAllAvecCompagnie(): array
    {
        return $this->createQueryBuilder('a')
            ->innerJoin('a.compagnie', 'c')
            ->addSelect('c')
            ->orderBy('c.nom', 'ASC')
            ->addOrderBy('a.immatriculation', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
