<?php

namespace App\Repository;

use App\Entity\Avion;
use App\Entity\Vol;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Vol>
 */
class VolRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vol::class);
    }

    /**
     * Tous les vols avec leur compagnie et leur avion (JOIN), du plus proche au plus lointain.
     *
     * @return Vol[]
     */
    public function findAllAvecDetails(): array
    {
        return $this->createQueryBuilder('v')
            ->innerJoin('v.compagnie', 'c')->addSelect('c')
            ->innerJoin('v.avion', 'a')->addSelect('a')
            ->orderBy('v.dateDepart', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Règle R4 : cet avion a-t-il déjà un vol à moins de 3 heures de $date ?
     * Retourne le vol en conflit, ou null si l'avion est libre.
     * $exclureId sert à ne pas se comparer à soi-même quand on modifie un vol.
     */
    public function avionOccupe(Avion $avion, \DateTimeImmutable $date, ?int $exclureId = null): ?Vol
    {
        $qb = $this->createQueryBuilder('v')
            ->andWhere('v.avion = :avion')
            ->andWhere('v.dateDepart > :debut')
            ->andWhere('v.dateDepart < :fin')
            ->setParameter('avion', $avion)
            ->setParameter('debut', $date->modify('-3 hours'))
            ->setParameter('fin', $date->modify('+3 hours'))
            ->setMaxResults(1);

        if ($exclureId !== null) {
            $qb->andWhere('v.id != :id')->setParameter('id', $exclureId);
        }

        return $qb->getQuery()->getOneOrNullResult();
    }


    /**
     * Recherche par destination (contient, sans tenir compte de la casse) et/ou par jour de départ.
     * Les deux filtres sont facultatifs et combinables.
     *
     * DQL n'a pas de fonction DATE() : on cherche donc entre 00:00 du jour et 00:00 du lendemain.
     *
     * @return Vol[]
     */
    public function rechercher(?string $destination, ?\DateTimeImmutable $date): array
    {
        $qb = $this->createQueryBuilder('v')
            ->innerJoin('v.compagnie', 'c')->addSelect('c')
            ->innerJoin('v.avion', 'a')->addSelect('a')
            ->orderBy('v.dateDepart', 'ASC');

        if ($destination !== null && $destination !== '') {
            $qb->andWhere('v.destination LIKE :destination')
                ->setParameter('destination', '%' . $destination . '%');
        }

        if ($date !== null) {
            $debut = $date->setTime(0, 0);
            $qb->andWhere('v.dateDepart >= :debut')
                ->andWhere('v.dateDepart < :fin')
                ->setParameter('debut', $debut)
                ->setParameter('fin', $debut->modify('+1 day'));
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Les prochains départs (pour le tableau de bord).
     *
     * @return Vol[]
     */
    public function prochains(int $limite = 5): array
    {
        return $this->createQueryBuilder('v')
            ->innerJoin('v.compagnie', 'c')->addSelect('c')
            ->innerJoin('v.avion', 'a')->addSelect('a')
            ->where('v.dateDepart > :maintenant')
            ->setParameter('maintenant', new \DateTimeImmutable())
            ->orderBy('v.dateDepart', 'ASC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getResult();
    }

    /** Nombre de vols qui n'ont pas encore décollé. */
    public function compterAVenir(): int
    {
        return (int) $this->createQueryBuilder('v')
            ->select('COUNT(v.id)')
            ->where('v.dateDepart > :maintenant')
            ->setParameter('maintenant', new \DateTimeImmutable())
            ->getQuery()
            ->getSingleScalarResult();
    }
}
