<?php

namespace App\Module;

use App\Controller\Admin\BloqueContenidoCrudController;
use App\Controller\Admin\PaginaCrudController;
use App\Entity\ConfiguracionSitio;
use App\Repository\BloqueContenidoRepository;
use App\Repository\PaginaRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;

class PaginasModule implements AdminModuleInterface
{
    public function __construct(
        private readonly PaginaRepository $paginaRepository,
        private readonly BloqueContenidoRepository $bloqueRepository,
    ) {
    }

    public function getCodigo(): string
    {
        return 'paginas';
    }

    public function getPrioridad(): int
    {
        return 30;
    }

    public function estaActivo(ConfiguracionSitio $config): bool
    {
        return $config->isModuloPaginasActivo();
    }

    public function getMenuItems(ConfiguracionSitio $config): iterable
    {
        yield MenuItem::section('Páginas y Bloques')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(PaginaCrudController::class, 'Páginas Personalizadas', 'fa fa-file-lines')
            ->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(BloqueContenidoCrudController::class, 'Bloques de Contenido', 'fa fa-cubes')
            ->setPermission('ROLE_EDITOR');
    }

    public function getDashboardCards(ConfiguracionSitio $config): array
    {
        $totalPaginas = $this->paginaRepository->count([]);
        $visibles = $this->paginaRepository->count(['publicada' => true]);
        $totalBloques = $this->bloqueRepository->count([]);

        return [
            [
                'badge' => 'Páginas',
                'badgeClass' => 'bg-primary-subtle text-primary',
                'titulo' => sprintf('%d Página(s)', $totalPaginas),
                'descripcion' => sprintf('%d visible(s) al público.', $visibles),
                'permiso' => 'ROLE_EDITOR',
            ],
            [
                'badge' => 'Bloques',
                'badgeClass' => 'bg-info text-dark',
                'titulo' => sprintf('%d Bloque(s)', $totalBloques),
                'descripcion' => 'Editables por página.',
                'permiso' => 'ROLE_EDITOR',
            ],
        ];
    }
}
