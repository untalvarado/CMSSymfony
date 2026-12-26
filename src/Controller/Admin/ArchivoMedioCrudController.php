<?php

namespace App\Controller\Admin;

use App\Entity\ArchivoMedio;
use App\Service\ImageOptimizer;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * @extends AbstractCrudController<ArchivoMedio>
 */
#[IsGranted('ROLE_COLABORADOR')]
class ArchivoMedioCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly ImageOptimizer $imageOptimizer,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return ArchivoMedio::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Archivo de Medio')
            ->setEntityLabelInPlural('Biblioteca de Medios')
            ->setPageTitle(Crud::PAGE_INDEX, 'Biblioteca de Medios (Reutilizable en todo el sitio)')
            ->setDefaultSort(['actualizadoEn' => 'DESC', 'id' => 'DESC'])
            ->setPaginatorPageSize(30);
    }

    public function configureActions(Actions $actions): Actions
    {
        $abrirArchivo = Action::new('abrirArchivo', 'Abrir', 'fa fa-external-link-alt')
            ->linkToUrl(static fn (ArchivoMedio $m): string => $m->getRutaPublica() ?? '#')
            ->displayIf(static fn (ArchivoMedio $m): bool => $m->getRutaPublica() !== null)
            ->setHtmlAttributes(['target' => '_blank', 'rel' => 'noopener noreferrer']);

        return $actions
            ->add(Crud::PAGE_INDEX, $abrirArchivo)
            ->add(Crud::PAGE_EDIT, $abrirArchivo);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(ChoiceFilter::new('carpeta', 'Carpeta')->setChoices(ArchivoMedio::CARPETAS))
            ->add(EntityFilter::new('terminos', 'Taxonomía / Etiqueta'));
    }

    public function configureFields(string $pageName): iterable
    {
        $uploadDir = $this->getUploadDir();
        (new Filesystem())->mkdir($uploadDir);

        yield FormField::addFieldset('Archivo y Metadatos')
            ->setHelp('Las imágenes JPG/PNG/WebP se optimizan automáticamente a WebP (máx. 1800px). Luego puedes reutilizar el archivo desde Bloques, Blog, Tipos de Contenido o copiando su URL.');
        yield ImageField::new('archivo', 'Archivo')
            ->setBasePath('uploads/medios')
            ->setUploadDir('public/uploads/medios')
            ->setUploadedFileNamePattern('medio-[slug]-[timestamp].[extension]')
            ->setRequired($pageName === Crud::PAGE_NEW)
            ->setFormTypeOption('attr', ['accept' => '.jpg,.jpeg,.png,.webp,.gif,.svg,.pdf,image/*,application/pdf'])
            ->setHelp('Acepta imágenes (JPG, PNG, WebP, SVG) y documentos PDF.');
        yield TextField::new('titulo', 'Título');
        yield ChoiceField::new('carpeta', 'Carpeta')
            ->setChoices(ArchivoMedio::CARPETAS)
            ->renderAsBadges();
        yield TextField::new('textoAlt', 'Texto alternativo (Alt SEO)')
            ->setRequired(false)
            ->hideOnIndex();
        yield AssociationField::new('terminos', 'Taxonomías / Etiquetas')
            ->setFormTypeOption('by_reference', false)
            ->setRequired(false)
            ->hideOnIndex();

        yield TextField::new('rutaPublica', 'URL pública')
            ->onlyOnIndex()
            ->renderAsHtml()
            ->formatValue(static function (?string $value): string {
                if ($value === null || $value === '') {
                    return '—';
                }
                $safe = htmlspecialchars($value, ENT_QUOTES);

                return sprintf(
                    '<div class="d-inline-flex align-items-center gap-2 flex-wrap">'
                    . '<code style="font-size: 0.78rem;">%s</code>'
                    . '<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.72rem;" '
                    . 'onclick="navigator.clipboard.writeText(window.location.origin + \'%s\'); const b=this; b.textContent=\'¡Copiada!\'; setTimeout(()=>b.textContent=\'Copiar URL\', 1500);">'
                    . 'Copiar URL</button></div>',
                    $safe,
                    $safe,
                );
            });
        yield TextField::new('tamanoLegible', 'Peso')->onlyOnIndex();
        yield TextField::new('dimensionesTexto', 'Dimensiones / Tipo')->onlyOnIndex();
        yield DateTimeField::new('actualizadoEn', 'Actualizado')->onlyOnIndex();
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->procesarArchivo($entityInstance);
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->procesarArchivo($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }

    public function deleteEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $archivo = $entityInstance instanceof ArchivoMedio ? $entityInstance->getArchivo() : null;
        parent::deleteEntity($entityManager, $entityInstance);

        if ($archivo !== null && $archivo !== '') {
            $fullPath = $this->getUploadDir() . DIRECTORY_SEPARATOR . ltrim($archivo, '/\\');
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    private function procesarArchivo(mixed $entityInstance): void
    {
        if (!$entityInstance instanceof ArchivoMedio) {
            return;
        }

        $entityInstance->setActualizadoEn(new \DateTimeImmutable());

        $archivo = $entityInstance->getArchivo();
        if ($archivo === null || trim($archivo) === '') {
            return;
        }

        $dir = $this->getUploadDir();
        $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $archivo = $this->imageOptimizer->optimizeInPlace($dir, $archivo, 1800) ?? $archivo;
            $entityInstance->setArchivo($archivo);
        }

        $fullPath = $dir . DIRECTORY_SEPARATOR . ltrim($archivo, '/\\');
        if (!is_file($fullPath)) {
            return;
        }

        $entityInstance->setTamanoBytes((int) filesize($fullPath));

        $mime = \function_exists('mime_content_type') ? @mime_content_type($fullPath) : false;
        if (is_string($mime) && $mime !== '') {
            $entityInstance->setMimeType($mime);
        }

        $info = @getimagesize($fullPath);
        if ($info !== false && isset($info[0], $info[1])) {
            $entityInstance->setAnchoPx((int) $info[0]);
            $entityInstance->setAltoPx((int) $info[1]);
        } else {
            $entityInstance->setAnchoPx(null);
            $entityInstance->setAltoPx(null);
        }
    }

    private function getUploadDir(): string
    {
        return $this->projectDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'medios';
    }
}
