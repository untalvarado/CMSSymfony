<?php

namespace App\Controller;

use App\Repository\ArticuloBlogRepository;
use App\Repository\CategoriaBlogRepository;
use App\Repository\ConfiguracionSitioRepository;
use App\Repository\TaxonomiaRepository;
use App\Repository\TerminoTaxonomiaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BlogController extends AbstractController
{
    #[Route('/blog', name: 'app_blog')]
    public function index(
        Request $request,
        ConfiguracionSitioRepository $configRepository,
        ArticuloBlogRepository $articuloRepository,
        CategoriaBlogRepository $categoriaRepository,
        TaxonomiaRepository $taxonomiaRepository,
        TerminoTaxonomiaRepository $terminoRepository,
    ): Response {
        $config = $configRepository->obtenerActual();
        if (!$config->isModuloBlogActivo()) {
            throw $this->createNotFoundException('Módulo de blog desactivado.');
        }

        $categoriaSlug = trim((string) $request->query->get('categoria', ''));
        $terminoSlug = trim((string) $request->query->get('termino', ''));
        $busqueda = trim((string) $request->query->get('q', ''));

        $categorias = $categoriaRepository->findActivas();
        $categoriaActiva = $categoriaSlug !== ''
            ? $categoriaRepository->findOneBy(['slug' => $categoriaSlug, 'activa' => true])
            : null;

        $taxonomias = $config->isModuloTaxonomiasActivo() ? $taxonomiaRepository->findActivasPara('blog') : [];
        $terminoActivo = $config->isModuloTaxonomiasActivo() && $terminoSlug !== ''
            ? $terminoRepository->findOneBy(['slug' => $terminoSlug, 'activo' => true])
            : null;

        $articulos = $articuloRepository->findPublicados($categoriaActiva, $busqueda !== '' ? $busqueda : null, $terminoActivo);

        return $this->render('blog/index.html.twig', [
            'articulos' => $articulos,
            'categorias' => $categorias,
            'categoria_activa' => $categoriaActiva,
            'taxonomias' => $taxonomias,
            'termino_activo' => $terminoActivo,
            'busqueda' => $busqueda,
        ]);
    }

    #[Route('/blog/{slug}', name: 'app_blog_detalle')]
    public function detalle(
        string $slug,
        ConfiguracionSitioRepository $configRepository,
        ArticuloBlogRepository $articuloRepository,
    ): Response {
        $config = $configRepository->obtenerActual();
        if (!$config->isModuloBlogActivo()) {
            throw $this->createNotFoundException('Módulo de blog desactivado.');
        }

        $articulo = $articuloRepository->findOneBy(['slug' => $slug]);

        if ($articulo === null || (!$articulo->isPublicado() && !$this->isGranted('ROLE_EDITOR'))) {
            throw $this->createNotFoundException('Artículo no encontrado.');
        }

        $recientes = $articuloRepository->findRecientesExcluyendo((int) $articulo->getId(), 3);

        return $this->render('blog/detalle.html.twig', [
            'articulo' => $articulo,
            'recientes' => $recientes,
        ]);
    }
}
