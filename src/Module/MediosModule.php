<?php

namespace App\Module;

use App\Controller\Admin\ArchivoMedioCrudController;
use App\Entity\ConfiguracionSitio;
use App\Repository\ArchivoMedioRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;

class MediosModule implements AdminModuleInterface
{
    public function __construct(
        private readonly ArchivoMedioRepository $medioRepository,
    ) {
    }

    public function getCodigo(): string
    {
        return 'medios';
    }

    public function getPrioridad(): int
    {
        return 15;
    }

    public function estaActivo(ConfiguracionSitio $config): bool
    {
        return $config->isModuloMediosActivo();
    }

    public function getMenuItems(ConfiguracionSitio $config): iterable
    {
        yield MenuItem::section('Biblioteca de Medios')->setPermission('ROLE_COLABORADOR');
        yield MenuItem::linkTo(ArchivoMedioCrudController::class, 'Medios y Archivos', 'fa fa-photo-film')
            ->setPermission('ROLE_COLABORADOR');
    }

    public function getDashboardCards(ConfiguracionSitio $config): array
    {
        $total = $this->medioRepository->count([]);
        $bytes = $this->medioRepository->getTamanoTotalBytes();
        $peso = $bytes >= 1048576
            ? sprintf('%.2f MB usados.', $bytes / 1048576)
            : sprintf('%.1f KB usados.', $bytes / 1024);

        return [[
            'badge' => 'Medios',
            'badgeClass' => 'bg-indigo-subtle text-primary',
            'titulo' => sprintf('%d Archivo(s)', $total),
            'descripcion' => $total > 0 ? $peso : 'Biblioteca lista para reutilizar.',
            'permiso' => 'ROLE_COLABORADOR',
        ]];
    }
}
