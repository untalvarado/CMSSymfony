<?php

namespace App\Module;

use App\Entity\ConfiguracionSitio;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Menu\MenuItemInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

class ModuloRegistry
{
    /** @var list<AdminModuleInterface> */
    private array $modulos;

    /**
     * @param iterable<AdminModuleInterface> $modulos
     */
    public function __construct(
        #[AutowireIterator('app.admin_module')]
        iterable $modulos,
    ) {
        $lista = [];
        foreach ($modulos as $modulo) {
            $lista[] = $modulo;
        }

        usort($lista, static fn (AdminModuleInterface $a, AdminModuleInterface $b): int => $a->getPrioridad() <=> $b->getPrioridad());
        $this->modulos = $lista;
    }

    /**
     * @return list<AdminModuleInterface>
     */
    public function getActivos(ConfiguracionSitio $config): array
    {
        return array_values(array_filter(
            $this->modulos,
            static fn (AdminModuleInterface $m): bool => $m->estaActivo($config)
        ));
    }

    /**
     * @return iterable<MenuItemInterface>
     */
    public function getMenuItems(ConfiguracionSitio $config): iterable
    {
        foreach ($this->getActivos($config) as $modulo) {
            yield from $modulo->getMenuItems($config);
        }
    }

    /**
     * @return list<array{
     *     badge: string,
     *     badgeClass: string,
     *     titulo: string,
     *     descripcion: string,
     *     permiso: string
     * }>
     */
    public function getDashboardCards(ConfiguracionSitio $config): array
    {
        $cards = [];
        foreach ($this->getActivos($config) as $modulo) {
            foreach ($modulo->getDashboardCards($config) as $card) {
                $cards[] = $card;
            }
        }

        return $cards;
    }
}
