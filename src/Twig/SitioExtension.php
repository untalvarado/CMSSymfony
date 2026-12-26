<?php

namespace App\Twig;

use App\Entity\BloqueContenido;
use App\Entity\ConfiguracionSitio;
use App\Entity\ElementoMenu;
use App\Repository\BloqueContenidoRepository;
use App\Repository\ConfiguracionSitioRepository;
use App\Repository\ElementoMenuRepository;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class SitioExtension extends AbstractExtension
{
    private ?ConfiguracionSitio $configCache = null;

    /** @var array<string, list<ElementoMenu>> */
    private array $menuCache = [];

    public function __construct(
        private readonly ConfiguracionSitioRepository $configRepository,
        private readonly ElementoMenuRepository $menuRepository,
        private readonly BloqueContenidoRepository $bloqueRepository,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('sitio_config', $this->getConfig(...)),
            new TwigFunction('sitio_menu', $this->getMenu(...)),
            new TwigFunction('sitio_menu_url', $this->resolveMenuUrl(...)),
            new TwigFunction('sitio_bloques', $this->getBloques(...)),
        ];
    }

    public function getConfig(): ConfiguracionSitio
    {
        if ($this->configCache === null) {
            try {
                $this->configCache = $this->configRepository->obtenerActual();
            } catch (\Throwable) {
                $this->configCache = new ConfiguracionSitio();
            }
        }

        return $this->configCache;
    }

    /**
     * @return list<ElementoMenu>
     */
    public function getMenu(string $ubicacion): array
    {
        if (!isset($this->menuCache[$ubicacion])) {
            try {
                $config = $this->getConfig();
                $elementos = $this->menuRepository->findActivosPorUbicacion($ubicacion);
                $this->menuCache[$ubicacion] = array_values(array_filter(
                    $elementos,
                    static function (ElementoMenu $item) use ($config): bool {
                        if ($item->getRutaInterna() === 'app_blog' && !$config->isModuloBlogActivo()) {
                            return false;
                        }
                        if ($item->getRutaInterna() === 'app_galeria' && !$config->isModuloGaleriaActivo()) {
                            return false;
                        }

                        $pagina = $item->getPaginaPersonalizada();
                        if ($pagina !== null && (!$config->isModuloPaginasActivo() || !$pagina->isPublicada())) {
                            return false;
                        }

                        $tipo = $item->getTipoContenido();
                        if ($tipo !== null && (!$config->isModuloContenidosActivo() || !$tipo->isActivo())) {
                            return false;
                        }

                        return true;
                    }
                ));
            } catch (\Throwable) {
                $this->menuCache[$ubicacion] = [];
            }
        }

        return $this->menuCache[$ubicacion];
    }

    public function resolveMenuUrl(ElementoMenu $elemento): string
    {
        if ($elemento->getUrlExterna() !== null && $elemento->getUrlExterna() !== '') {
            return $elemento->getUrlExterna();
        }

        if ($elemento->getTipoContenido() !== null) {
            try {
                return $this->urlGenerator->generate('app_pagina_dinamica', [
                    'slug' => $elemento->getTipoContenido()->getSlug(),
                ]);
            } catch (\Throwable) {
                return '#';
            }
        }

        if ($elemento->getPaginaPersonalizada() !== null) {
            try {
                return $this->urlGenerator->generate('app_pagina_dinamica', [
                    'slug' => $elemento->getPaginaPersonalizada()->getSlug(),
                ]);
            } catch (\Throwable) {
                return '#';
            }
        }

        if ($elemento->getRutaInterna() !== null && $elemento->getRutaInterna() !== '') {
            try {
                return $this->urlGenerator->generate($elemento->getRutaInterna());
            } catch (\Throwable) {
                return '#';
            }
        }

        return '#';
    }

    /**
     * @return list<BloqueContenido>
     */
    public function getBloques(string $pagina): array
    {
        return $this->bloqueRepository->findActivosPorPagina($pagina);
    }
}
