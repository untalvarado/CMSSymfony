<?php

namespace App\Repository;

use App\Entity\ArticuloBlog;
use App\Entity\CategoriaBlog;
use App\Entity\TerminoTaxonomia;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ArticuloBlog>
 */
class ArticuloBlogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArticuloBlog::class);
    }

    /**
     * @return list<ArticuloBlog>
     */
    public function findPublicados(?CategoriaBlog $categoria = null, ?string $busqueda = null, ?TerminoTaxonomia $termino = null): array
    {
        $qb = $this->createQueryBuilder('a')
            ->leftJoin('a.categoria', 'c')
            ->addSelect('c')
            ->leftJoin('a.terminos', 't')
            ->addSelect('t')
            ->andWhere('a.publicado = :pub')
            ->setParameter('pub', true)
            ->orderBy('a.destacado', 'DESC')
            ->addOrderBy('a.publicadoEn', 'DESC');

        if ($categoria !== null) {
            $qb->andWhere('a.categoria = :cat')->setParameter('cat', $categoria);
        }

        if ($termino !== null) {
            $qb->innerJoin('a.terminos', 'tf')
                ->andWhere('tf = :termino')
                ->setParameter('termino', $termino);
        }

        if ($busqueda !== null && trim($busqueda) !== '') {
            $qb->andWhere('LOWER(a.titulo) LIKE :q OR LOWER(a.extracto) LIKE :q')
                ->setParameter('q', '%' . mb_strtolower(trim($busqueda)) . '%');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return list<ArticuloBlog>
     */
    public function findPublicadosPorTermino(TerminoTaxonomia $termino): array
    {
        return $this->findPublicados(null, null, $termino);
    }

    /**
     * @return list<ArticuloBlog>
     */
    public function findRecientesExcluyendo(int $excluirId, int $limite = 3): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.publicado = :pub')
            ->andWhere('a.id != :id')
            ->setParameter('pub', true)
            ->setParameter('id', $excluirId)
            ->orderBy('a.publicadoEn', 'DESC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getResult();
    }
}
