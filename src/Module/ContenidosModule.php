<?php

namespace App\Module;

use App\Controller\Admin\EntradaContenidoCrudController;
use App\Controller\Admin\TipoContenidoCrudController;
use App\Entity\ConfiguracionSitio;
use App\Repository\EntradaContenidoRepository;
use App\Repository\TipoContenidoRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;

class ContenidosModule implements AdminModuleInterface
{
    public function __construct(
        private readonly TipoContenidoRepository $tipoRepository,
        private readonly EntradaContenidoRepository $entradaRepository,
    ) {
    }

    public function getCodigo(): string
    {
        return 'contenidos';
    }

    public function getPrioridad(): int
    {
        return 40;
    }

    public function estaActivo(ConfiguracionSitio $config): bool
    {
        return $config->isModuloContenidosActivo();
    }

    public function getMenuItems(ConfiguracionSitio $config): iterable
    {
        yield MenuItem::section('Tipos de Contenido')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(TipoContenidoCrudController::class, 'Gestionar Tipos', 'fa fa-sliders')
            ->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(EntradaContenidoCrudController::class, 'Todas las Entradas', 'fa fa-layer-group')
            ->setPermission('ROLE_EDITOR');

        foreach ($this->tipoRepository->findActivosParaMenuAdmin() as $tipo) {
            yield MenuItem::linkTo(EntradaContenidoCrudController::class, $tipo->getNombre(), $tipo->getIcono())
                ->setQueryParameter('tipo', (string) $tipo->getId())
                ->setPermission('ROLE_EDITOR');
        }
    }

    public function getDashboardCards(ConfiguracionSitio $config): array
    {
        $tipos = $this->tipoRepository->count(['activo' => true]);
        $entradas = $this->entradaRepository->count([]);

        return [[
            'badge' => 'Contenidos',
            'badgeClass' => 'bg-dark text-white',
            'titulo' => sprintf('%d Tipo(s)', $tipos),
            'descripcion' => sprintf('%d entrada(s) registrada(s).', $entradas),
            'permiso' => 'ROLE_EDITOR',
        ]];
    }
}
