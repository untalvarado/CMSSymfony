<?php

namespace App\Controller\Admin;

use App\Entity\Taxonomia;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * @extends AbstractCrudController<Taxonomia>
 */
#[IsGranted('ROLE_ADMIN')]
class TaxonomiaCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly SluggerInterface $slugger,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Taxonomia::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Taxonomía')
            ->setEntityLabelInPlural('Taxonomías')
            ->setDefaultSort(['orden' => 'ASC', 'nombre' => 'ASC']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add(BooleanFilter::new('activa', 'Activa'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Definición de la Taxonomía')
            ->setHelp('Las taxonomías permiten clasificar transversalmente Blog, Galerías y Tipos de Contenido (ej. Temas, Etiquetas, Regiones, Años).');
        yield TextField::new('nombre', 'Nombre');
        yield SlugField::new('slug', 'Slug')
            ->setTargetFieldName('nombre')
            ->setRequired(false)
            ->setHelp('Usado en la ruta pública /taxonomia/{slug}/{termino}.');
        yield TextareaField::new('descripcion', 'Descripción (opcional)')
            ->setRequired(false)
            ->hideOnIndex();
        yield IntegerField::new('cantidadTerminosActivos', 'Términos')
            ->onlyOnIndex();
        yield IntegerField::new('orden', 'Orden');
        yield BooleanField::new('activa', 'Activa');

        yield FormField::addFieldset('Alcance y Comportamiento');
        yield BooleanField::new('jerarquica', 'Jerárquica (padre/hijo)')
            ->hideOnIndex();
        yield BooleanField::new('aplicaABlog', 'Aplica a Blog');
        yield BooleanField::new('aplicaAGaleria', 'Aplica a Galería');
        yield BooleanField::new('aplicaAContenidos', 'Aplica a Tipos de Contenido');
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
        if (!$entityInstance instanceof Taxonomia) {
            return;
        }

        if ($entityInstance->getSlug() === '') {
            $entityInstance->setSlug(strtolower($this->slugger->slug($entityInstance->getNombre())->toString()));
        }
    }
}
