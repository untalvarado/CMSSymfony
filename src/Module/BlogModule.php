<?php

namespace App\Module;

use App\Controller\Admin\ArticuloBlogCrudController;
use App\Controller\Admin\CategoriaBlogCrudController;
use App\Entity\ConfiguracionSitio;
use App\Repository\ArticuloBlogRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;

class BlogModule implements AdminModuleInterface
{
    public function __construct(
        private readonly ArticuloBlogRepository $articuloRepository,
    ) {
    }

    public function getCodigo(): string
    {
        return 'blog';
    }

    public function getPrioridad(): int
    {
        return 20;
    }

    public function estaActivo(ConfiguracionSitio $config): bool
    {
        return $config->isModuloBlogActivo();
    }

    public function getMenuItems(ConfiguracionSitio $config): iterable
    {
        yield MenuItem::section('Blog')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(ArticuloBlogCrudController::class, 'Artículos del Blog', 'fa fa-pen-nib')
            ->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(CategoriaBlogCrudController::class, 'Categorías del Blog', 'fa fa-tags')
            ->setPermission('ROLE_EDITOR');
    }

    public function getDashboardCards(ConfiguracionSitio $config): array
    {
        $total = $this->articuloRepository->count([]);
        $publicados = $this->articuloRepository->count(['publicado' => true]);

        return [[
            'badge' => 'Blog',
            'badgeClass' => 'bg-warning text-dark',
            'titulo' => sprintf('%d Artículo(s)', $total),
            'descripcion' => sprintf('%d publicado(s).', $publicados),
            'permiso' => 'ROLE_EDITOR',
        ]];
    }
}
