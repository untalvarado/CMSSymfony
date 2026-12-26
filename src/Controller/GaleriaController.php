<?php

namespace App\Controller;

use App\Repository\AlbumGaleriaRepository;
use App\Repository\ConfiguracionSitioRepository;
use App\Repository\TaxonomiaRepository;
use App\Repository\TerminoTaxonomiaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GaleriaController extends AbstractController
{
    #[Route('/galeria', name: 'app_galeria')]
    public function index(
        Request $request,
        ConfiguracionSitioRepository $configRepository,
        AlbumGaleriaRepository $albumRepository,
        TaxonomiaRepository $taxonomiaRepository,
        TerminoTaxonomiaRepository $terminoRepository,
    ): Response {
        $config = $configRepository->obtenerActual();
        if (!$config->isModuloGaleriaActivo()) {
            throw $this->createNotFoundException('Módulo de galería desactivado.');
        }

        $terminoSlug = trim((string) $request->query->get('termino', ''));
        $taxonomias = $config->isModuloTaxonomiasActivo() ? $taxonomiaRepository->findActivasPara('galeria') : [];
        $terminoActivo = $config->isModuloTaxonomiasActivo() && $terminoSlug !== ''
            ? $terminoRepository->findOneBy(['slug' => $terminoSlug, 'activo' => true])
            : null;

        $albumes = $albumRepository->findPublicadosConFotos($terminoActivo);

        return $this->render('galeria/index.html.twig', [
            'albumes' => $albumes,
            'taxonomias' => $taxonomias,
            'termino_activo' => $terminoActivo,
        ]);
    }

    #[Route('/galeria/{slug}', name: 'app_galeria_album')]
    public function album(
        string $slug,
        ConfiguracionSitioRepository $configRepository,
        AlbumGaleriaRepository $albumRepository,
    ): Response {
        $config = $configRepository->obtenerActual();
        if (!$config->isModuloGaleriaActivo()) {
            throw $this->createNotFoundException('Módulo de galería desactivado.');
        }

        $album = $albumRepository->findOneBy(['slug' => $slug]);

        if ($album === null || (!$album->isPublicado() && !$this->isGranted('ROLE_COLABORADOR'))) {
            throw $this->createNotFoundException('Álbum no encontrado.');
        }

        $fotos = [];
        foreach ($album->getFotos() as $foto) {
            if ($foto->isPublicado() && $foto->getArchivoPublicPath()) {
                $fotos[] = $foto;
            }
        }

        return $this->render('galeria/album.html.twig', [
            'album' => $album,
            'fotos' => $fotos,
        ]);
    }
}
