<?php

namespace App\Module;

use App\Controller\Admin\ConfiguracionSitioCrudController;
use App\Controller\Admin\ElementoMenuCrudController;
use App\Controller\Admin\UserCrudController;
use App\Entity\ConfiguracionSitio;
use App\Repository\ElementoMenuRepository;
use App\Repository\UserRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;

class SistemaModule implements AdminModuleInterface
{
    public function __construct(
        private readonly ElementoMenuRepository $menuRepository,
        private readonly UserRepository $userRepository,
    ) {
    }

    public function getCodigo(): string
    {
        return 'sistema';
    }

    public function getPrioridad(): int
    {
        return 90;
    }

    public function estaActivo(ConfiguracionSitio $config): bool
    {
        return true;
    }

    public function getMenuItems(ConfiguracionSitio $config): iterable
    {
        yield MenuItem::section('Configuración y Sistema')->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(ConfiguracionSitioCrudController::class, 'Identidad, Módulos y Errores', 'fa fa-palette')
            ->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(ElementoMenuCrudController::class, 'Menú y Footer', 'fa fa-bars')
            ->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(UserCrudController::class, 'Usuarios y Roles', 'fa fa-users')
            ->setPermission('ROLE_ADMIN');
    }

    public function getDashboardCards(ConfiguracionSitio $config): array
    {
        return [
            [
                'badge' => 'Navegación',
                'badgeClass' => 'bg-primary',
                'titulo' => sprintf('%d Enlace(s)', $this->menuRepository->count([])),
                'descripcion' => 'Header y Footer.',
                'permiso' => 'ROLE_ADMIN',
            ],
            [
                'badge' => 'Seguridad',
                'badgeClass' => 'bg-secondary',
                'titulo' => sprintf('%d Usuario(s)', $this->userRepository->count([])),
                'descripcion' => 'Admin, Editor y Colaborador.',
                'permiso' => 'ROLE_ADMIN',
            ],
        ];
    }
}
