<?php

namespace App\Controller\Admin;

use App\Entity\TerminoTaxonomia;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * @extends AbstractCrudController<TerminoTaxonomia>
 */
#[IsGranted('ROLE_EDITOR')]
class TerminoTaxonomiaCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly SluggerInterface $slugger,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return TerminoTaxonomia::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Término')
            ->setEntityLabelInPlural('Términos de Taxonomía')
            ->setDefaultSort(['taxonomia' => 'ASC', 'orden' => 'ASC', 'nombre' => 'ASC'])
            ->setPaginatorPageSize(30);
    }

    public function configureActions(Actions $actions): Actions
    {
        $verArchivo = Action::new('verArchivo', 'Ver archivo', 'fa fa-external-link-alt')
            ->linkToUrl(static fn (TerminoTaxonomia $t): string => sprintf(
                '/taxonomia/%s/%s',
                $t->getTaxonomia()?->getSlug() ?? '',
                $t->getSlug()
            ))
            ->setHtmlAttributes(['target' => '_blank', 'rel' => 'noopener noreferrer']);

        return $actions->add(Crud::PAGE_INDEX, $verArchivo);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('taxonomia', 'Taxonomía'))
            ->add(BooleanFilter::new('activo', 'Activo'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('taxonomia', 'Taxonomía');
        yield TextField::new('nombre', 'Nombre del término');
        yield SlugField::new('slug', 'Slug')
            ->setTargetFieldName('nombre')
            ->setRequired(false);
        yield AssociationField::new('padre', 'Término padre (opcional)')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextareaField::new('descripcion', 'Descripción (opcional)')
            ->setRequired(false)
            ->hideOnIndex();
        yield IntegerField::new('orden', 'Orden');
        yield BooleanField::new('activo', 'Activo');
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
        if (!$entityInstance instanceof TerminoTaxonomia) {
            return;
        }

        if ($entityInstance->getSlug() === '') {
            $entityInstance->setSlug(strtolower($this->slugger->slug($entityInstance->getNombre())->toString()));
        }

        if ($entityInstance->getPadre() !== null && $entityInstance->getPadre()->getId() === $entityInstance->getId()) {
            $entityInstance->setPadre(null);
        }
    }
}
