<?php

namespace App\Repository;

use App\Entity\ArchivoMedio;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ArchivoMedio>
 */
class ArchivoMedioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArchivoMedio::class);
    }

    public function getTamanoTotalBytes(): int
    {
        $total = $this->createQueryBuilder('m')
            ->select('COALESCE(SUM(m.tamanoBytes), 0)')
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $total;
    }
}
