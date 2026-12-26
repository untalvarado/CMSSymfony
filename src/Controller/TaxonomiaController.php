<?php

namespace App\Controller;

use App\Repository\AlbumGaleriaRepository;
use App\Repository\ArticuloBlogRepository;
use App\Repository\ConfiguracionSitioRepository;
use App\Repository\EntradaContenidoRepository;
use App\Repository\TerminoTaxonomiaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TaxonomiaController extends AbstractController
{
    #[Route('/taxonomia/{taxonomiaSlug}/{terminoSlug}', name: 'app_taxonomia_termino', requirements: ['taxonomiaSlug' => '[a-z0-9-]+', 'terminoSlug' => '[a-z0-9-]+'])]
    public function termino(
        string $taxonomiaSlug,
        string $terminoSlug,
        ConfiguracionSitioRepository $configRepository,
        TerminoTaxonomiaRepository $terminoRepository,
        ArticuloBlogRepository $articuloRepository,
        AlbumGaleriaRepository $albumRepository,
        EntradaContenidoRepository $entradaRepository,
    ): Response {
        $config = $configRepository->obtenerActual();
        if (!$config->isModuloTaxonomiasActivo()) {
            throw $this->createNotFoundException('Módulo de taxonomías desactivado.');
        }

        $termino = $terminoRepository->findActivoPorSlugs($taxonomiaSlug, $terminoSlug);
        if ($termino === null) {
            throw $this->createNotFoundException('Término de taxonomía no encontrado.');
        }

        $articulos = $config->isModuloBlogActivo()
            ? $articuloRepository->findPublicadosPorTermino($termino)
            : [];
        $albumes = $config->isModuloGaleriaActivo()
            ? $albumRepository->findPublicadosConFotos($termino)
            : [];
        $entradas = $config->isModuloContenidosActivo()
            ? $entradaRepository->findPublicadasPorTermino($termino)
            : [];

        return $this->render('taxonomia/termino.html.twig', [
            'termino' => $termino,
            'taxonomia' => $termino->getTaxonomia(),
            'articulos' => $articulos,
            'albumes' => $albumes,
            'entradas' => $entradas,
        ]);
    }
}
