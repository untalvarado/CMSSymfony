<?php

namespace App\Module;

use App\Entity\ConfiguracionSitio;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Menu\MenuItemInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.admin_module')]
interface AdminModuleInterface
{
    public function getCodigo(): string;

    public function getPrioridad(): int;

    public function estaActivo(ConfiguracionSitio $config): bool;

    /**
     * @return iterable<MenuItemInterface>
     */
    public function getMenuItems(ConfiguracionSitio $config): iterable;

    /**
     * @return list<array{
     *     badge: string,
     *     badgeClass: string,
     *     titulo: string,
     *     descripcion: string,
     *     permiso: string
     * }>
     */
    public function getDashboardCards(ConfiguracionSitio $config): array;
}
