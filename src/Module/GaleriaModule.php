<?php

namespace App\Module;

use App\Controller\Admin\AlbumGaleriaCrudController;
use App\Controller\Admin\FotoGaleriaCrudController;
use App\Entity\ConfiguracionSitio;
use App\Repository\AlbumGaleriaRepository;
use App\Repository\FotoGaleriaRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;

class GaleriaModule implements AdminModuleInterface
{
    public function __construct(
        private readonly AlbumGaleriaRepository $albumRepository,
        private readonly FotoGaleriaRepository $fotoRepository,
    ) {
    }

    public function getCodigo(): string
    {
        return 'galeria';
    }

    public function getPrioridad(): int
    {
        return 10;
    }

    public function estaActivo(ConfiguracionSitio $config): bool
    {
        return $config->isModuloGaleriaActivo();
    }

    public function getMenuItems(ConfiguracionSitio $config): iterable
    {
        yield MenuItem::section('Galería')->setPermission('ROLE_COLABORADOR');
        yield MenuItem::linkTo(AlbumGaleriaCrudController::class, 'Álbumes de Galería', 'fa fa-folder-open')
            ->setPermission('ROLE_COLABORADOR');
        yield MenuItem::linkTo(FotoGaleriaCrudController::class, 'Fotografías', 'fa fa-images')
            ->setPermission('ROLE_COLABORADOR');
    }

    public function getDashboardCards(ConfiguracionSitio $config): array
    {
        $fotos = $this->fotoRepository->count([]);
        $albumes = $this->albumRepository->count([]);

        return [[
            'badge' => 'Galería',
            'badgeClass' => 'bg-success-subtle text-success',
            'titulo' => sprintf('%d Foto(s)', $fotos),
            'descripcion' => sprintf('En %d álbum(es).', $albumes),
            'permiso' => 'ROLE_COLABORADOR',
        ]];
    }
}
