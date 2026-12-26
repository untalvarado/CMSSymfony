<?php

namespace App\Controller\Admin;

use App\Module\ModuloRegistry;
use App\Repository\ConfiguracionSitioRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly ConfiguracionSitioRepository $configuracionRepository,
        private readonly ModuloRegistry $moduloRegistry,
    ) {
    }

    public function index(): Response
    {
        $config = $this->configuracionRepository->obtenerActual();

        return $this->render('admin/dashboard.html.twig', [
            'cards' => $this->moduloRegistry->getDashboardCards($config),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        $config = $this->configuracionRepository->obtenerActual();
        $version = $config->getActualizadoEn()->getTimestamp();
        $logoUrl = '/' . ltrim($config->getLogoHeaderPublicPath(), '/');
        $faviconUrl = '/' . ltrim($config->getFaviconAdminPublicPath(), '/') . '?v=' . $version;

        return Dashboard::new()
            ->setTitle(sprintf(
                '<img src="%s" alt="%s" style="height: 36px; width: auto;">',
                htmlspecialchars($logoUrl, ENT_QUOTES),
                htmlspecialchars($config->getNombreSitio(), ENT_QUOTES),
            ))
            ->setFaviconPath($faviconUrl)
            ->setLocales(['es' => 'Español'])
            ->renderContentMaximized();
    }

    public function configureCrud(): Crud
    {
        return Crud::new()
            ->overrideTemplate('layout', 'admin/layout.html.twig');
    }

    public function configureMenuItems(): iterable
    {
        $config = $this->configuracionRepository->obtenerActual();

        yield MenuItem::linkToDashboard('Panel Principal', 'fa fa-home');

        yield from $this->moduloRegistry->getMenuItems($config);

        yield MenuItem::section('Sitio Público');
        yield MenuItem::linkToRoute('Ver Portada', 'fa fa-globe', 'app_home');
        if ($config->isModuloBlogActivo()) {
            yield MenuItem::linkToRoute('Ver Blog', 'fa fa-book-open', 'app_blog');
        }
        if ($config->isModuloGaleriaActivo()) {
            yield MenuItem::linkToRoute('Ver Galería', 'fa fa-images', 'app_galeria');
        }
    }
}
