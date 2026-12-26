<?php

namespace App\Controller;

use App\Repository\AlbumGaleriaRepository;
use App\Repository\ArticuloBlogRepository;
use App\Repository\ConfiguracionSitioRepository;
use App\Repository\EntradaContenidoRepository;
use App\Repository\PaginaRepository;
use App\Repository\TerminoTaxonomiaRepository;
use App\Repository\TipoContenidoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SeoController extends AbstractController
{
    #[Route('/sitemap.xml', name: 'app_sitemap', defaults: ['_format' => 'xml'], methods: ['GET'])]
    public function sitemap(
        ConfiguracionSitioRepository $configRepository,
        ArticuloBlogRepository $articuloRepository,
        AlbumGaleriaRepository $albumRepository,
        PaginaRepository $paginaRepository,
        TipoContenidoRepository $tipoRepository,
        EntradaContenidoRepository $entradaRepository,
        TerminoTaxonomiaRepository $terminoRepository,
    ): Response {
        $config = $configRepository->obtenerActual();
        $urls = [];

        $rutasBase = [
            ['route' => 'app_home', 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['route' => 'app_nosotros', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'app_contacto', 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];
        if ($config->isModuloBlogActivo()) {
            $rutasBase[] = ['route' => 'app_blog', 'changefreq' => 'weekly', 'priority' => '0.9'];
        }
        if ($config->isModuloGaleriaActivo()) {
            $rutasBase[] = ['route' => 'app_galeria', 'changefreq' => 'weekly', 'priority' => '0.8'];
        }

        foreach ($rutasBase as $r) {
            $urls[] = [
                'loc' => $this->generateUrl($r['route'], [], UrlGeneratorInterface::ABSOLUTE_URL),
                'lastmod' => null,
                'changefreq' => $r['changefreq'],
                'priority' => $r['priority'],
            ];
        }

        if ($config->isModuloBlogActivo()) {
            foreach ($articuloRepository->findPublicados() as $art) {
                $urls[] = [
                    'loc' => $this->generateUrl('app_blog_detalle', ['slug' => $art->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                    'lastmod' => $art->getActualizadoEn()->format('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            }
        }

        if ($config->isModuloGaleriaActivo()) {
            foreach ($albumRepository->findPublicadosConFotos() as $album) {
                $urls[] = [
                    'loc' => $this->generateUrl('app_galeria_album', ['slug' => $album->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                    'lastmod' => ($album->getFechaEvento() ?? $album->getCreadoEn())->format('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }
        }

        if ($config->isModuloPaginasActivo()) {
            foreach ($paginaRepository->findPublicadas() as $pag) {
                $urls[] = [
                    'loc' => $this->generateUrl('app_pagina_dinamica', ['slug' => $pag->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                    'lastmod' => $pag->getActualizadaEn()->format('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }
        }

        if ($config->isModuloContenidosActivo()) {
            foreach ($tipoRepository->findActivos() as $tipo) {
                $urls[] = [
                    'loc' => $this->generateUrl('app_pagina_dinamica', ['slug' => $tipo->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                    'lastmod' => $tipo->getActualizadoEn()->format('Y-m-d'),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
            foreach ($entradaRepository->findPublicadasDeTiposActivos() as $entrada) {
                $urls[] = [
                    'loc' => $this->generateUrl('app_pagina_dinamica', [
                        'slug' => ltrim($entrada->getRutaPublica(), '/'),
                    ], UrlGeneratorInterface::ABSOLUTE_URL),
                    'lastmod' => $entrada->getActualizadoEn()->format('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }
        }

        if ($config->isModuloTaxonomiasActivo()) {
            foreach ($terminoRepository->findActivos() as $term) {
                $tax = $term->getTaxonomia();
                if ($tax === null) {
                    continue;
                }
                $urls[] = [
                    'loc' => $this->generateUrl('app_taxonomia_termino', [
                        'taxonomiaSlug' => $tax->getSlug(),
                        'terminoSlug' => $term->getSlug(),
                    ], UrlGeneratorInterface::ABSOLUTE_URL),
                    'lastmod' => null,
                    'changefreq' => 'weekly',
                    'priority' => '0.6',
                ];
            }
        }

        $response = $this->render('seo/sitemap.xml.twig', ['urls' => $urls]);
        $response->headers->set('Content-Type', 'application/xml; charset=UTF-8');

        return $response;
    }

    #[Route('/robots.txt', name: 'app_robots', defaults: ['_format' => 'txt'], methods: ['GET'])]
    public function robots(): Response
    {
        $sitemapUrl = $this->generateUrl('app_sitemap', [], UrlGeneratorInterface::ABSOLUTE_URL);
        $llmsUrl = $this->generateUrl('app_llms_txt', [], UrlGeneratorInterface::ABSOLUTE_URL);

        $content = implode("\n", [
            '# Políticas de rastreo para buscadores tradicionales y motores de respuesta IA (GEO)',
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /ingresar',
            'Disallow: /salir',
            '',
            'User-agent: OAI-SearchBot',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: ChatGPT-User',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: PerplexityBot',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: ClaudeBot',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: Google-Extended',
            'Allow: /',
            'Disallow: /admin',
            '',
            'Sitemap: ' . $sitemapUrl,
            '# Resumen estructurado para IA: ' . $llmsUrl,
            '',
        ]);

        return new Response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    #[Route('/llms.txt', name: 'app_llms_txt', defaults: ['_format' => 'txt'], methods: ['GET'])]
    public function llmsTxt(
        ConfiguracionSitioRepository $configRepository,
        ArticuloBlogRepository $articuloRepository,
        AlbumGaleriaRepository $albumRepository,
        PaginaRepository $paginaRepository,
        TipoContenidoRepository $tipoRepository,
        EntradaContenidoRepository $entradaRepository,
    ): Response {
        $sitio = $configRepository->obtenerActual();
        $articulos = $sitio->isModuloBlogActivo() ? $articuloRepository->findPublicados() : [];
        $albumes = $sitio->isModuloGaleriaActivo() ? $albumRepository->findPublicadosConFotos() : [];
        $paginas = $sitio->isModuloPaginasActivo() ? $paginaRepository->findPublicadas() : [];
        $tipos = $sitio->isModuloContenidosActivo() ? $tipoRepository->findActivos() : [];
        $entradas = $sitio->isModuloContenidosActivo() ? $entradaRepository->findPublicadasDeTiposActivos() : [];

        $lineas = [
            '# ' . $sitio->getNombreSitio(),
            '',
            '> ' . $sitio->getDescripcionSeo(),
            '',
            '## Secciones Principales',
            sprintf('- [Inicio](%s): Portada principal del sitio.', $this->generateUrl('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL)),
            sprintf('- [Nosotros](%s): Información institucional y preguntas frecuentes.', $this->generateUrl('app_nosotros', [], UrlGeneratorInterface::ABSOLUTE_URL)),
        ];

        if ($sitio->isModuloBlogActivo()) {
            $lineas[] = sprintf('- [Blog](%s): Publicaciones, guías y novedades.', $this->generateUrl('app_blog', [], UrlGeneratorInterface::ABSOLUTE_URL));
        }
        if ($sitio->isModuloGaleriaActivo()) {
            $lineas[] = sprintf('- [Galería](%s): Álbumes fotográficos optimizados en WebP.', $this->generateUrl('app_galeria', [], UrlGeneratorInterface::ABSOLUTE_URL));
        }
        foreach ($tipos as $tipo) {
            $lineas[] = sprintf(
                '- [%s](%s): %s',
                $tipo->getNombre(),
                $this->generateUrl('app_pagina_dinamica', ['slug' => $tipo->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                $tipo->getDescripcion() ?: 'Colección administrable de contenidos.',
            );
        }
        $lineas[] = sprintf('- [Contacto](%s): Canales de comunicación.', $this->generateUrl('app_contacto', [], UrlGeneratorInterface::ABSOLUTE_URL));

        if ($articulos !== []) {
            $lineas[] = '';
            $lineas[] = '## Artículos Publicados';
            foreach (array_slice($articulos, 0, 15) as $art) {
                $lineas[] = sprintf(
                    '- [%s](%s) (%s): %s',
                    $art->getTitulo(),
                    $this->generateUrl('app_blog_detalle', ['slug' => $art->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                    $art->getPublicadoEn()->format('Y-m-d'),
                    $art->getExtracto(),
                );
            }
        }

        if ($albumes !== []) {
            $lineas[] = '';
            $lineas[] = '## Álbumes en la Galería';
            foreach ($albumes as $al) {
                $lineas[] = sprintf(
                    '- [%s](%s) (%d fotos): %s',
                    $al->getTitulo(),
                    $this->generateUrl('app_galeria_album', ['slug' => $al->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                    $al->getCantidadFotosPublicadas(),
                    $al->getDescripcion() ?: 'Colección fotográfica.',
                );
            }
        }

        if ($entradas !== []) {
            $lineas[] = '';
            $lineas[] = '## Contenidos Personalizados';
            foreach (array_slice($entradas, 0, 20) as $entrada) {
                $lineas[] = sprintf(
                    '- [%s](%s) [%s]: %s',
                    $entrada->getTitulo(),
                    $this->generateUrl('app_pagina_dinamica', ['slug' => ltrim($entrada->getRutaPublica(), '/')], UrlGeneratorInterface::ABSOLUTE_URL),
                    $entrada->getTipoContenido()?->getNombre() ?? 'Contenido',
                    $entrada->getSeoDescription(),
                );
            }
        }

        if ($paginas !== []) {
            $lineas[] = '';
            $lineas[] = '## Páginas Adicionales';
            foreach ($paginas as $pag) {
                $lineas[] = sprintf(
                    '- [%s](%s): %s',
                    $pag->getTitulo(),
                    $this->generateUrl('app_pagina_dinamica', ['slug' => $pag->getSlug()], UrlGeneratorInterface::ABSOLUTE_URL),
                    $pag->getSeoDescription(),
                );
            }
        }

        $lineas[] = '';

        return new Response(implode("\n", $lineas), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
