<?php

namespace App\Module;

use App\Controller\Admin\TaxonomiaCrudController;
use App\Controller\Admin\TerminoTaxonomiaCrudController;
use App\Entity\ConfiguracionSitio;
use App\Repository\TaxonomiaRepository;
use App\Repository\TerminoTaxonomiaRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;

class TaxonomiasModule implements AdminModuleInterface
{
    public function __construct(
        private readonly TaxonomiaRepository $taxonomiaRepository,
        private readonly TerminoTaxonomiaRepository $terminoRepository,
    ) {
    }

    public function getCodigo(): string
    {
        return 'taxonomias';
    }

    public function getPrioridad(): int
    {
        return 50;
    }

    public function estaActivo(ConfiguracionSitio $config): bool
    {
        return $config->isModuloTaxonomiasActivo();
    }

    public function getMenuItems(ConfiguracionSitio $config): iterable
    {
        yield MenuItem::section('Taxonomías')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(TaxonomiaCrudController::class, 'Taxonomías', 'fa fa-sitemap')
            ->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(TerminoTaxonomiaCrudController::class, 'Términos / Etiquetas', 'fa fa-tag')
            ->setPermission('ROLE_EDITOR');
    }

    public function getDashboardCards(ConfiguracionSitio $config): array
    {
        $taxonomias = $this->taxonomiaRepository->count(['activa' => true]);
        $terminos = $this->terminoRepository->count(['activo' => true]);

        return [[
            'badge' => 'Taxonomías',
            'badgeClass' => 'bg-secondary-subtle text-secondary',
            'titulo' => sprintf('%d Término(s)', $terminos),
            'descripcion' => sprintf('En %d taxonomía(s) activa(s).', $taxonomias),
            'permiso' => 'ROLE_EDITOR',
        ]];
    }
}
