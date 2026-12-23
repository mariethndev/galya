<?php

namespace App\Repository;

use App\Entity\Chien;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Chien>
 */
class ChienRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Chien::class);
    }

    /**
     * Retourne les chiens disponibles et publiés selon les filtres sélectionnés.
     *
     * @return Chien[]
     */
    public function findByFilters(
        ?string $sexe = null,
        ?string $taille = null,
        bool $urgence = false,
        bool $compatibleChats = false,
        bool $compatibleEnfants = false
    ): array {
        $qb = $this->createQueryBuilder('c')
            ->andWhere('c.disponible = :disponible')
            ->setParameter('disponible', true)
            ->andWhere('c.publie = :publie')
            ->setParameter('publie', true)
            ->orderBy('c.adoptionUrgente', 'DESC')
            ->addOrderBy('c.dateArrivee', 'DESC');

        if ($sexe) {
            $qb->andWhere('c.sexe = :sexe')
               ->setParameter('sexe', $sexe);
        }

        if ($taille) {
            $qb->andWhere('c.taille = :taille')
               ->setParameter('taille', $taille);
        }

        if ($urgence) {
            $qb->andWhere('c.adoptionUrgente = :urgence')
               ->setParameter('urgence', true);
        }

        if ($compatibleChats) {
            $qb->andWhere('c.compatibleChats = :chats')
               ->setParameter('chats', true);
        }

        if ($compatibleEnfants) {
            $qb->andWhere('c.compatibleEnfants = :enfants')
               ->setParameter('enfants', true);
        }

        return $qb->getQuery()->getResult();
    }
}