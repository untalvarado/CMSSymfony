<?php

namespace App\Controller\Admin;

use Psr\Cache\CacheItemPoolInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class MantenimientoController extends AbstractController
{
    public function __construct(
        private readonly KernelInterface $kernel,
        #[Autowire(service: 'cache.app')]
        private readonly CacheItemPoolInterface $appCache,
    ) {
    }

    #[Route('/admin/mantenimiento/limpiar-cache', name: 'admin_limpiar_cache', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function limpiarCache(Request $request): Response
    {
        if (!$this->isCsrfTokenValid('limpiar_cache', (string) $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token de seguridad inválido. Intenta nuevamente.');

            return $this->redirectToAdminOrReferer($request);
        }

        // 1. Aplicar actualizaciones pendientes de base de datos (migraciones de Doctrine)
        $migracionOk = true;
        $estadoBd = 'BD actualizada';

        try {
            $application = new Application($this->kernel);
            $application->setAutoExit(false);

            $input = new ArrayInput([
                'command' => 'doctrine:migrations:migrate',
                '--no-interaction' => true,
                '--allow-no-migration' => true,
            ]);
            $output = new BufferedOutput();

            $exitCode = $application->run($input, $output);
            $salida = trim($output->fetch());

            if ($exitCode !== 0) {
                $migracionOk = false;
                $resumenError = preg_replace('/\s+/', ' ', mb_substr($salida, 0, 260)) ?: 'Error desconocido al migrar la base de datos.';
                $this->addFlash('danger', sprintf('No se pudieron aplicar las actualizaciones de BD: %s', $resumenError));
            } elseif (str_contains($salida, 'Already at the latest version') || str_contains($salida, 'No migrations to execute')) {
                $estadoBd = 'BD al día (sin migraciones pendientes)';
            } else {
                $estadoBd = 'actualizaciones de BD aplicadas';
            }
        } catch (\Throwable $e) {
            $migracionOk = false;
            $this->addFlash('danger', sprintf('Error al actualizar la base de datos: %s', $e->getMessage()));
        }

        // 2. Limpiar caché del sistema
        $detalles = [];

        if ($this->appCache->clear()) {
            $detalles[] = 'caché de aplicación';
        }

        $fs = new Filesystem();
        $twigCacheDir = $this->kernel->getCacheDir() . '/twig';
        if ($fs->exists($twigCacheDir)) {
            $fs->remove($twigCacheDir);
            $detalles[] = 'plantillas Twig';
        }

        $poolsDir = $this->kernel->getCacheDir() . '/pools';
        if ($fs->exists($poolsDir)) {
            $fs->remove($poolsDir);
            $detalles[] = 'pools de caché';
        }

        if (\function_exists('opcache_reset') && @opcache_reset()) {
            $detalles[] = 'OPcache PHP';
        }

        $resumenCache = $detalles !== [] ? implode(', ', $detalles) : 'sin elementos pendientes';

        if ($migracionOk) {
            $this->addFlash(
                'success',
                sprintf('Mantenimiento completado: %s y caché limpiada (%s).', $estadoBd, $resumenCache)
            );
        } else {
            $this->addFlash(
                'warning',
                sprintf('La caché fue limpiada (%s), pero revisa el error de base de datos anterior.', $resumenCache)
            );
        }

        return $this->redirectToAdminOrReferer($request);
    }

    private function redirectToAdminOrReferer(Request $request): Response
    {
        $referer = $request->headers->get('referer');
        if ($referer !== null) {
            $host = $request->getSchemeAndHttpHost();
            if (str_starts_with($referer, $host . '/admin')) {
                return $this->redirect($referer);
            }
        }

        return $this->redirectToRoute('admin');
    }
}
