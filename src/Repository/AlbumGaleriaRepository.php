<?php

namespace App\Repository;

use App\Entity\AlbumGaleria;
use App\Entity\TerminoTaxonomia;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AlbumGaleria>
 */
class AlbumGaleriaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AlbumGaleria::class);
    }

    /**
     * @return list<AlbumGaleria>
     */
    public function findPublicadosConFotos(?TerminoTaxonomia $termino = null): array
    {
        $qb = $this->createQueryBuilder('a')
            ->leftJoin('a.fotos', 'f')
            ->addSelect('f')
            ->leftJoin('a.terminos', 't')
            ->addSelect('t')
            ->andWhere('a.publicado = :pub')
            ->setParameter('pub', true)
            ->orderBy('a.orden', 'ASC')
            ->addOrderBy('a.fechaEvento', 'DESC')
            ->addOrderBy('a.id', 'DESC');

        if ($termino !== null) {
            $qb->innerJoin('a.terminos', 'tf')
                ->andWhere('tf = :termino')
                ->setParameter('termino', $termino);
        }

        return $qb->getQuery()->getResult();
    }
}
