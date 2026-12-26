<?php

namespace App\Controller\Admin;

use App\Entity\Pagina;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * @extends AbstractCrudController<Pagina>
 */
#[IsGranted('ROLE_EDITOR')]
class PaginaCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly SluggerInterface $slugger,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Pagina::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Página')
            ->setEntityLabelInPlural('Páginas Personalizadas')
            ->setDefaultSort(['actualizadaEn' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        $verPagina = Action::new('verPagina', 'Ver página', 'fa fa-external-link-alt')
            ->linkToUrl(static fn (Pagina $pagina): string => $pagina->getRutaPublica())
            ->setHtmlAttributes(['target' => '_blank', 'rel' => 'noopener noreferrer']);

        return $actions
            ->add(Crud::PAGE_INDEX, $verPagina)
            ->add(Crud::PAGE_EDIT, $verPagina);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add(BooleanFilter::new('publicada', 'Visible / Publicada'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Datos de la Página')
            ->setHelp('Cada página creada aquí queda disponible en su propia ruta (ej. /podcast o /servicios/consultoria). Si la ocultas, deja de mostrarse al público, en menús y en el sitemap.');
        yield TextField::new('titulo', 'Título');
        yield SlugField::new('slug', 'Ruta propia (URL)')
            ->setTargetFieldName('titulo')
            ->setRequired(false)
            ->formatValue(static fn (?string $value): string => $value ? '/' . ltrim($value, '/') : '')
            ->setHelp('Desbloquea el candado para escribir una ruta personalizada, incluso con subrutas (ej. "servicios/consultoria" crea /servicios/consultoria). No uses rutas reservadas como admin, blog, galeria, nosotros o contacto.');
        yield TextareaField::new('subtitulo', 'Subtítulo / Introducción (opcional)')
            ->setRequired(false)
            ->hideOnIndex();
        yield BooleanField::new('mostrarCabecera', 'Mostrar cabecera con título')
            ->setHelp('Desactívalo si vas a construir toda la página usando un bloque tipo Hero.')
            ->hideOnIndex();
        yield BooleanField::new('publicada', 'Visible / Publicada')
            ->setHelp('Desactívalo para ocultar la página del público, de los menús y del sitemap (los editores aún pueden previsualizarla).');
        yield DateTimeField::new('actualizadaEn', 'Actualizada')->hideOnForm();

        yield FormField::addFieldset('Contenido Principal (Opcional)');
        yield TextEditorField::new('contenido', 'Contenido editorial')
            ->setRequired(false)
            ->setHelp('Puedes escribir contenido aquí y/o agregar bloques editables desde "Bloques de Contenido" seleccionando esta página.')
            ->hideOnIndex();

        yield FormField::addFieldset('SEO / GEO (Opcional)');
        yield TextField::new('metaTitulo', 'Meta Título (Google)')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextareaField::new('metaDescripcion', 'Meta Descripción')
            ->setRequired(false)
            ->hideOnIndex();
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->prepararPagina($entityInstance);
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->prepararPagina($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }

    private function prepararPagina(mixed $entityInstance): void
    {
        if (!$entityInstance instanceof Pagina) {
            return;
        }

        if ($entityInstance->getSlug() === '') {
            $generado = strtolower($this->slugger->slug($entityInstance->getTitulo())->toString());
            if ($generado === '' || in_array($generado, Pagina::RUTAS_RESERVADAS, true)) {
                $generado = ($generado !== '' ? $generado . '-' : 'pagina-') . substr(md5((string) microtime(true)), 0, 6);
            }
            $entityInstance->setSlug($generado);
        }

        $entityInstance->setActualizadaEn(new \DateTimeImmutable());
    }
}
