<?php

namespace App\Controller\Admin;

use App\Entity\Pagina;
use App\Entity\TipoContenido;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * @extends AbstractCrudController<TipoContenido>
 */
#[IsGranted('ROLE_ADMIN')]
class TipoContenidoCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly SluggerInterface $slugger,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return TipoContenido::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Tipo de Contenido')
            ->setEntityLabelInPlural('Tipos de Contenido')
            ->setDefaultSort(['orden' => 'ASC', 'nombre' => 'ASC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        $verSeccion = Action::new('verSeccion', 'Ver sección', 'fa fa-external-link-alt')
            ->linkToUrl(static fn (TipoContenido $tipo): string => $tipo->getRutaPublica())
            ->setHtmlAttributes(['target' => '_blank', 'rel' => 'noopener noreferrer']);

        return $actions
            ->add(Crud::PAGE_INDEX, $verSeccion)
            ->add(Crud::PAGE_EDIT, $verSeccion);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add(BooleanFilter::new('activo', 'Visible / Activo'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Identidad y Ruta del Tipo de Contenido')
            ->setHelp('Crea colecciones personalizadas (ej. Proyectos, Eventos, Podcast, Recursos) con su propia ruta (/proyectos), diseño y clasificación por taxonomías.');
        yield TextField::new('nombre', 'Nombre plural')
            ->setHelp('Ej: Proyectos, Eventos, Podcast.');
        yield TextField::new('nombreSingular', 'Nombre singular')
            ->setHelp('Ej: Proyecto, Evento, Episodio.')
            ->hideOnIndex();
        yield SlugField::new('slug', 'Ruta base')
            ->setTargetFieldName('nombre')
            ->setRequired(false)
            ->formatValue(static fn (?string $value): string => $value ? '/' . ltrim($value, '/') : '')
            ->setHelp('Creará el listado en /{ruta} y cada detalle en /{ruta}/{slug}.');
        yield TextareaField::new('descripcion', 'Descripción de la sección')
            ->setRequired(false)
            ->hideOnIndex();
        yield ChoiceField::new('layout', 'Diseño visual')
            ->setChoices(TipoContenido::LAYOUTS);
        yield ChoiceField::new('icono', 'Ícono en el panel')
            ->setChoices(TipoContenido::ICONOS)
            ->hideOnIndex();
        yield ChoiceField::new('schemaTipo', 'Schema.org (SEO)')
            ->setChoices(TipoContenido::SCHEMAS)
            ->hideOnIndex();
        yield IntegerField::new('cantidadEntradasPublicadas', 'Entradas')
            ->onlyOnIndex();
        yield IntegerField::new('orden', 'Orden');
        yield BooleanField::new('activo', 'Visible / Activo');

        yield FormField::addFieldset('Capacidades habilitadas');
        yield BooleanField::new('usaPortada', 'Imagen de portada (WebP)')
            ->hideOnIndex();
        yield BooleanField::new('usaFecha', 'Fecha de referencia / evento')
            ->hideOnIndex();
        yield BooleanField::new('usaEnlaceExterno', 'Botón / enlace externo')
            ->hideOnIndex();
        yield BooleanField::new('usaAtributosExtra', 'Ficha técnica (Clave | Valor)')
            ->hideOnIndex();
        yield BooleanField::new('usaResumenGeo', 'Puntos clave GEO')
            ->hideOnIndex();
        yield BooleanField::new('mostrarEnMenuAdmin', 'Acceso directo en menú lateral Admin')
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
        if (!$entityInstance instanceof TipoContenido) {
            return;
        }

        if ($entityInstance->getSlug() === '') {
            $slug = strtolower($this->slugger->slug($entityInstance->getNombre())->toString());
            if ($slug === '' || in_array($slug, [...Pagina::RUTAS_RESERVADAS, 'taxonomia'], true)) {
                $slug = ($slug !== '' ? $slug . '-' : 'coleccion-') . substr(md5((string) microtime(true)), 0, 5);
            }
            $entityInstance->setSlug($slug);
        }

        $entityInstance->setActualizadoEn(new \DateTimeImmutable());
    }
}
