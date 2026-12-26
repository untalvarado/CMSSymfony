<?php

namespace App\Repository;

use App\Entity\Taxonomia;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Taxonomia>
 */
class TaxonomiaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Taxonomia::class);
    }

    /**
     * @return list<Taxonomia>
     */
    public function findActivasPara(string $destino): array
    {
        $campo = match ($destino) {
            'blog' => 'aplicaABlog',
            'galeria' => 'aplicaAGaleria',
            default => 'aplicaAContenidos',
        };

        return $this->createQueryBuilder('t')
            ->leftJoin('t.terminos', 'term')
            ->addSelect('term')
            ->andWhere('t.activa = :activa')
            ->andWhere(sprintf('t.%s = :aplica', $campo))
            ->setParameter('activa', true)
            ->setParameter('aplica', true)
            ->orderBy('t.orden', 'ASC')
            ->addOrderBy('t.nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
