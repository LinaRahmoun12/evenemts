<?php

namespace App\Repository;

use App\Entity\Evenement;
use App\Entity\Inscription;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Inscription>
 */
class InscriptionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Inscription::class);
    }

    /**
     * @return Inscription[]
     */
    public function findActives(Evenement $evenement): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.participant', 'p')
            ->addSelect('p')
            ->andWhere('i.evenement = :evenement')
            ->andWhere('i.statut = :statut')
            ->setParameter('evenement', $evenement)
            ->setParameter('statut', 'active')
            ->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
