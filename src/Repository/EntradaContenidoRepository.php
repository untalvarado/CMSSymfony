<?php

namespace App\Repository;

use App\Entity\EntradaContenido;
use App\Entity\TerminoTaxonomia;
use App\Entity\TipoContenido;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EntradaContenido>
 */
class EntradaContenidoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EntradaContenido::class);
    }

    /**
     * @return list<EntradaContenido>
     */
    public function findPublicadasPorTipo(TipoContenido $tipo, ?TerminoTaxonomia $termino = null, ?string $busqueda = null): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.terminos', 'term')
            ->addSelect('term')
            ->andWhere('e.tipoContenido = :tipo')
            ->andWhere('e.publicado = :pub')
            ->setParameter('tipo', $tipo)
            ->setParameter('pub', true)
            ->orderBy('e.destacado', 'DESC')
            ->addOrderBy('e.orden', 'ASC')
            ->addOrderBy('e.fechaReferencia', 'DESC')
            ->addOrderBy('e.creadoEn', 'DESC');

        if ($termino !== null) {
            $qb->innerJoin('e.terminos', 'tf')
                ->andWhere('tf = :termino')
                ->setParameter('termino', $termino);
        }

        if ($busqueda !== null && trim($busqueda) !== '') {
            $qb->andWhere('LOWER(e.titulo) LIKE :q OR LOWER(e.extracto) LIKE :q')
                ->setParameter('q', '%' . mb_strtolower(trim($busqueda)) . '%');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return list<EntradaContenido>
     */
    public function findPublicadasDeTiposActivos(): array
    {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.tipoContenido', 't')
            ->addSelect('t')
            ->andWhere('e.publicado = :pub')
            ->andWhere('t.activo = :activo')
            ->setParameter('pub', true)
            ->setParameter('activo', true)
            ->orderBy('e.actualizadoEn', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<EntradaContenido>
     */
    public function findPublicadasPorTermino(TerminoTaxonomia $termino): array
    {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.tipoContenido', 't')
            ->addSelect('t')
            ->innerJoin('e.terminos', 'term')
            ->andWhere('e.publicado = :pub')
            ->andWhere('t.activo = :activo')
            ->andWhere('term = :termino')
            ->setParameter('pub', true)
            ->setParameter('activo', true)
            ->setParameter('termino', $termino)
            ->orderBy('e.destacado', 'DESC')
            ->addOrderBy('e.creadoEn', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findPorTipoYSlug(TipoContenido $tipo, string $slug): ?EntradaContenido
    {
        return $this->findOneBy(['tipoContenido' => $tipo, 'slug' => $slug]);
    }
}
