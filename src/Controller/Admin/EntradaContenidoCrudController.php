<?php

namespace App\Controller\Admin;

use App\Entity\EntradaContenido;
use App\Repository\TipoContenidoRepository;
use App\Service\ImageOptimizer;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * @extends AbstractCrudController<EntradaContenido>
 */
#[IsGranted('ROLE_EDITOR')]
class EntradaContenidoCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly SluggerInterface $slugger,
        private readonly ImageOptimizer $imageOptimizer,
        private readonly TipoContenidoRepository $tipoRepository,
        private readonly RequestStack $requestStack,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return EntradaContenido::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        $tipoId = $this->requestStack->getCurrentRequest()?->query->getInt('tipo', 0) ?? 0;
        $tipo = $tipoId > 0 ? $this->tipoRepository->find($tipoId) : null;

        return $crud
            ->setEntityLabelInSingular($tipo?->getNombreSingular() ?: 'Entrada')
            ->setEntityLabelInPlural($tipo?->getNombre() ?: 'Entradas de Contenido')
            ->setDefaultSort(['destacado' => 'DESC', 'orden' => 'ASC', 'creadoEn' => 'DESC'])
            ->setPaginatorPageSize(25);
    }

    public function configureActions(Actions $actions): Actions
    {
        $verEntrada = Action::new('verEntrada', 'Ver', 'fa fa-external-link-alt')
            ->linkToUrl(static fn (EntradaContenido $e): string => $e->getRutaPublica())
            ->setHtmlAttributes(['target' => '_blank', 'rel' => 'noopener noreferrer']);

        return $actions
            ->add(Crud::PAGE_INDEX, $verEntrada)
            ->add(Crud::PAGE_EDIT, $verEntrada);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('tipoContenido', 'Tipo de contenido'))
            ->add(EntityFilter::new('terminos', 'Taxonomía / Término'))
            ->add(BooleanFilter::new('destacado', 'Destacado'))
            ->add(BooleanFilter::new('publicado', 'Publicado'));
    }

    public function createIndexQueryBuilder(
        SearchDto $searchDto,
        EntityDto $entityDto,
        FieldCollection $fields,
        FilterCollection $filters,
    ): QueryBuilder {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        $tipoId = $this->requestStack->getCurrentRequest()?->query->getInt('tipo', 0) ?? 0;
        if ($tipoId > 0) {
            $qb->andWhere('entity.tipoContenido = :tipoFiltro')
                ->setParameter('tipoFiltro', $tipoId);
        }

        return $qb;
    }

    public function createEntity(string $entityFqcn): EntradaContenido
    {
        $entrada = new EntradaContenido();

        $tipoId = $this->requestStack->getCurrentRequest()?->query->getInt('tipo', 0) ?? 0;
        if ($tipoId > 0) {
            $tipo = $this->tipoRepository->find($tipoId);
            if ($tipo !== null) {
                $entrada->setTipoContenido($tipo);
            }
        }

        return $entrada;
    }

    public function configureFields(string $pageName): iterable
    {
        $uploadDir = $this->projectDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'contenidos';
        (new Filesystem())->mkdir($uploadDir);

        yield FormField::addFieldset('Información Principal');
        yield AssociationField::new('tipoContenido', 'Tipo de contenido');
        yield TextField::new('titulo', 'Título');
        yield SlugField::new('slug', 'Slug (URL)')
            ->setTargetFieldName('titulo')
            ->setRequired(false)
            ->hideOnIndex();
        yield AssociationField::new('terminos', 'Taxonomías / Términos')
            ->setFormTypeOption('by_reference', false)
            ->setRequired(false)
            ->hideOnIndex();
        yield DateField::new('fechaReferencia', 'Fecha')
            ->setRequired(false);
        yield IntegerField::new('orden', 'Orden');
        yield BooleanField::new('destacado', 'Destacado');
        yield BooleanField::new('publicado', 'Publicado');

        yield FormField::addFieldset('Portada y Contenido');
        yield AssociationField::new('medioPortada', 'Elegir de Biblioteca de Medios')
            ->setRequired(false)
            ->setHelp('Reutiliza una imagen ya cargada en Biblioteca de Medios.')
            ->hideOnIndex();
        yield ImageField::new('imagenPortada', 'O subir imagen de portada directa')
            ->setBasePath('uploads/contenidos')
            ->setUploadDir('public/uploads/contenidos')
            ->setUploadedFileNamePattern('contenido-[slug]-[timestamp].[extension]')
            ->setRequired(false)
            ->setHelp('Se optimiza automáticamente a formato WebP ligero al guardar.')
            ->hideOnIndex();
        yield TextareaField::new('extracto', 'Extracto / Resumen')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextEditorField::new('contenido', 'Contenido principal')
            ->setRequired(false)
            ->hideOnIndex();

        yield FormField::addFieldset('Ficha Técnica y Enlace Externo (Opcional)');
        yield TextareaField::new('atributosExtra', 'Atributos clave | valor (uno por línea)')
            ->setRequired(false)
            ->setHelp('Ejemplo: "Ubicación | Bogotá" o "Duración | 45 min". Se muestran si el tipo de contenido tiene activa la ficha técnica.')
            ->hideOnIndex();
        yield TextField::new('enlaceExternoTexto', 'Texto botón externo')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextField::new('enlaceExternoUrl', 'URL externa')
            ->setRequired(false)
            ->hideOnIndex();

        yield FormField::addFieldset('SEO / GEO (Opcional)');
        yield TextareaField::new('resumenClave', 'Puntos clave GEO (uno por línea)')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextField::new('metaTitulo', 'Meta Título')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextareaField::new('metaDescripcion', 'Meta Descripción')
            ->setRequired(false)
            ->hideOnIndex();
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->preparar($entityInstance);
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->preparar($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }

    private function preparar(mixed $entityInstance): void
    {
        if (!$entityInstance instanceof EntradaContenido) {
            return;
        }

        if ($entityInstance->getSlug() === '') {
            $entityInstance->setSlug(strtolower($this->slugger->slug($entityInstance->getTitulo())->toString()));
        }

        $entityInstance->setActualizadoEn(new \DateTimeImmutable());

        if ($entityInstance->getImagenPortada()) {
            $dir = $this->projectDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'contenidos';
            $optimized = $this->imageOptimizer->optimizeInPlace($dir, $entityInstance->getImagenPortada(), 1600);
            $entityInstance->setImagenPortada($optimized);
        }
    }
}
