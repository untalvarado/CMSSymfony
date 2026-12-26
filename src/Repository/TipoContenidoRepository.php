<?php

namespace App\Repository;

use App\Entity\TipoContenido;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TipoContenido>
 */
class TipoContenidoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TipoContenido::class);
    }

    /**
     * @return list<TipoContenido>
     */
    public function findActivos(): array
    {
        return $this->findBy(['activo' => true], ['orden' => 'ASC', 'nombre' => 'ASC']);
    }

    /**
     * @return list<TipoContenido>
     */
    public function findActivosParaMenuAdmin(): array
    {
        return $this->findBy(['activo' => true, 'mostrarEnMenuAdmin' => true], ['orden' => 'ASC', 'nombre' => 'ASC']);
    }

    public function findActivoPorSlug(string $slug): ?TipoContenido
    {
        return $this->findOneBy(['slug' => $slug, 'activo' => true]);
    }
}
