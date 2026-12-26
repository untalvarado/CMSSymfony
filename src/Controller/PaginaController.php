<?php

namespace App\Controller;

use App\Repository\BloqueContenidoRepository;
use App\Repository\ConfiguracionSitioRepository;
use App\Repository\EntradaContenidoRepository;
use App\Repository\PaginaRepository;
use App\Repository\TaxonomiaRepository;
use App\Repository\TerminoTaxonomiaRepository;
use App\Repository\TipoContenidoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PaginaController extends AbstractController
{
    #[Route('/{slug}', name: 'app_pagina_dinamica', requirements: ['slug' => '[a-z0-9-]+(?:/[a-z0-9-]+)*'], priority: -50)]
    public function ver(
        string $slug,
        Request $request,
        ConfiguracionSitioRepository $configRepository,
        TipoContenidoRepository $tipoRepository,
        EntradaContenidoRepository $entradaRepository,
        TaxonomiaRepository $taxonomiaRepository,
        TerminoTaxonomiaRepository $terminoRepository,
        PaginaRepository $paginaRepository,
        BloqueContenidoRepository $bloqueRepository,
    ): Response {
        $config = $configRepository->obtenerActual();

        // 1. Resolver Tipos de Contenido creados por el usuario (/{tipoSlug} y /{tipoSlug}/{entradaSlug})
        if ($config->isModuloContenidosActivo()) {
            $segmentos = explode('/', $slug);

            if (count($segmentos) === 1) {
                $tipo = $tipoRepository->findActivoPorSlug($segmentos[0]);
                if ($tipo !== null) {
                    return $this->renderListaTipoContenido($tipo, $request, $config->isModuloTaxonomiasActivo(), $entradaRepository, $taxonomiaRepository, $terminoRepository);
                }
            } elseif (count($segmentos) === 2) {
                $tipo = $tipoRepository->findActivoPorSlug($segmentos[0]);
                if ($tipo !== null) {
                    $entrada = $entradaRepository->findPorTipoYSlug($tipo, $segmentos[1]);
                    if ($entrada !== null && ($entrada->isPublicado() || $this->isGranted('ROLE_EDITOR'))) {
                        return $this->render('contenido/detalle.html.twig', [
                            'tipo' => $tipo,
                            'entrada' => $entrada,
                        ]);
                    }
                }
            }
        }

        // 2. Resolver Páginas Personalizadas con ruta propia (simples o anidadas)
        if ($config->isModuloPaginasActivo()) {
            $pagina = $paginaRepository->findOneBy(['slug' => $slug]);

            if ($pagina !== null && ($pagina->isPublicada() || $this->isGranted('ROLE_EDITOR'))) {
                $bloques = $bloqueRepository->findActivosPorPaginaPersonalizada($pagina);

                return $this->render('pages/pagina_dinamica.html.twig', [
                    'pagina_entidad' => $pagina,
                    'bloques_personalizados' => $bloques,
                ]);
            }
        }

        throw $this->createNotFoundException('Página no encontrada.');
    }

    private function renderListaTipoContenido(
        \App\Entity\TipoContenido $tipo,
        Request $request,
        bool $taxonomiasActivas,
        EntradaContenidoRepository $entradaRepository,
        TaxonomiaRepository $taxonomiaRepository,
        TerminoTaxonomiaRepository $terminoRepository,
    ): Response {
        $busqueda = trim((string) $request->query->get('q', ''));
        $terminoParam = trim((string) $request->query->get('termino', ''));

        $taxonomias = $taxonomiasActivas ? $taxonomiaRepository->findActivasPara('contenidos') : [];
        $terminoActivo = null;

        if ($taxonomiasActivas && $terminoParam !== '') {
            $terminoActivo = $terminoRepository->findOneBy(['slug' => $terminoParam, 'activo' => true]);
        }

        $entradas = $entradaRepository->findPublicadasPorTipo(
            $tipo,
            $terminoActivo,
            $busqueda !== '' ? $busqueda : null,
        );

        return $this->render('contenido/index.html.twig', [
            'tipo' => $tipo,
            'entradas' => $entradas,
            'taxonomias' => $taxonomias,
            'termino_activo' => $terminoActivo,
            'busqueda' => $busqueda,
        ]);
    }
}
