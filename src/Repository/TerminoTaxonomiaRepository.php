<?php

namespace App\Repository;

use App\Entity\TerminoTaxonomia;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TerminoTaxonomia>
 */
class TerminoTaxonomiaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TerminoTaxonomia::class);
    }

    public function findActivoPorSlugs(string $taxonomiaSlug, string $terminoSlug): ?TerminoTaxonomia
    {
        return $this->createQueryBuilder('term')
            ->innerJoin('term.taxonomia', 'tax')
            ->addSelect('tax')
            ->andWhere('tax.slug = :taxSlug')
            ->andWhere('tax.activa = :activa')
            ->andWhere('term.slug = :termSlug')
            ->andWhere('term.activo = :activo')
            ->setParameter('taxSlug', $taxonomiaSlug)
            ->setParameter('activa', true)
            ->setParameter('termSlug', $terminoSlug)
            ->setParameter('activo', true)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return list<TerminoTaxonomia>
     */
    public function findActivos(): array
    {
        return $this->createQueryBuilder('term')
            ->innerJoin('term.taxonomia', 'tax')
            ->addSelect('tax')
            ->andWhere('tax.activa = :activa')
            ->andWhere('term.activo = :activo')
            ->setParameter('activa', true)
            ->setParameter('activo', true)
            ->orderBy('tax.orden', 'ASC')
            ->addOrderBy('term.orden', 'ASC')
            ->addOrderBy('term.nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
