<?php

namespace App\Controller\Admin;

use App\Entity\ConfiguracionSitio;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ColorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * @extends AbstractCrudController<ConfiguracionSitio>
 */
#[IsGranted('ROLE_ADMIN')]
class ConfiguracionSitioCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ConfiguracionSitio::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Identidad del Sitio')
            ->setEntityLabelInPlural('Identidad del Sitio')
            ->setPageTitle(Crud::PAGE_INDEX, 'Identidad del Sitio (Logos, Favicons y Footer)')
            ->setPageTitle(Crud::PAGE_EDIT, 'Editar Identidad del Sitio')
            ->showEntityActionsInlined();
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->disable(Action::DELETE, Action::BATCH_DELETE);
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Información General y SEO');
        yield TextField::new('nombreSitio', 'Nombre del sitio');
        yield TextField::new('lema', 'Lema / Subtítulo');
        yield TextareaField::new('descripcionSeo', 'Descripción SEO (Google y redes)')
            ->hideOnIndex();

        yield FormField::addFieldset('Logos y Favicons')
            ->setHelp('Si dejas un campo de imagen vacío se usa el recurso oficial por defecto en /images/brand/.');
        yield ImageField::new('logoHeader', 'Logo del Header')
            ->setBasePath('uploads/identidad')
            ->setUploadDir('public/uploads/identidad')
            ->setUploadedFileNamePattern('logo-header-[timestamp].[extension]')
            ->setRequired(false)
            ->setHelp('Por defecto usa logo-header.svg. Puedes subir PNG/SVG/WebP transparente.');
        yield IntegerField::new('alturaLogoHeader', 'Altura Logo Header (px)')
            ->setHelp('Recomendado entre 36 y 72 px para buena legibilidad (por defecto: 44).')
            ->hideOnIndex();
        yield ImageField::new('logoFooter', 'Logo del Footer')
            ->setBasePath('uploads/identidad')
            ->setUploadDir('public/uploads/identidad')
            ->setUploadedFileNamePattern('logo-footer-[timestamp].[extension]')
            ->setRequired(false)
            ->setHelp('Recomendado en versión blanca/clara para contraste sobre el fondo oscuro del footer.')
            ->hideOnIndex();
        yield IntegerField::new('alturaLogoFooter', 'Altura Logo Footer (px)')
            ->hideOnIndex();
        yield ImageField::new('favicon', 'Favicon del Sitio Público')
            ->setBasePath('uploads/identidad')
            ->setUploadDir('public/uploads/identidad')
            ->setUploadedFileNamePattern('favicon-[timestamp].[extension]')
            ->setRequired(false)
            ->setFormTypeOption('attr', ['accept' => '.png,.ico,.svg,.webp,image/png,image/x-icon,image/svg+xml,image/webp'])
            ->setHelp('Acepta PNG, ICO, SVG o WebP. Por defecto usa favicon.svg.');
        yield ImageField::new('faviconAdmin', 'Favicon del Panel Admin')
            ->setBasePath('uploads/identidad')
            ->setUploadDir('public/uploads/identidad')
            ->setUploadedFileNamePattern('favicon-admin-[timestamp].[extension]')
            ->setRequired(false)
            ->setFormTypeOption('attr', ['accept' => '.png,.ico,.svg,.webp,image/png,image/x-icon,image/svg+xml,image/webp'])
            ->setHelp('Acepta PNG, ICO, SVG o WebP. Por defecto usa favicon-admin.svg.');

        yield FormField::addFieldset('Botón Principal del Header');
        yield BooleanField::new('mostrarBotonHeader', 'Mostrar botón CTA en el Header')
            ->hideOnIndex();
        yield TextField::new('textoBotonHeader', 'Texto del botón Header')
            ->hideOnIndex();
        yield TextField::new('urlBotonHeader', 'URL del botón Header')
            ->setHelp('Ejemplo: /tienda, /mapa o un enlace externo https://...')
            ->hideOnIndex();

        yield FormField::addFieldset('Textos y Columnas del Footer');
        yield TextareaField::new('descripcionFooter', 'Descripción en el Footer')
            ->hideOnIndex();
        yield TextField::new('tituloColumnaFooter1', 'Título Columna 1 del Footer')
            ->hideOnIndex();
        yield TextField::new('tituloColumnaFooter2', 'Título Columna 2 del Footer')
            ->hideOnIndex();
        yield TextField::new('textoCopyright', 'Texto de Copyright (izquierda)')
            ->hideOnIndex();
        yield TextField::new('textoPieDerecho', 'Texto del pie (derecha)')
            ->hideOnIndex();

        yield FormField::addFieldset('Redes Sociales Oficiales');
        yield TextField::new('urlFacebook', 'Facebook')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextField::new('urlInstagram', 'Instagram')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextField::new('urlYoutube', 'YouTube (opcional)')
            ->setRequired(false)
            ->hideOnIndex();
        yield TextField::new('urlPatreon', 'Patreon (opcional)')
            ->setRequired(false)
            ->hideOnIndex();

        yield FormField::addFieldset('Módulos Activos del CMS')
            ->setHelp('Activa o desactiva módulos completos. Al desactivar uno, se oculta del panel admin, menú público, sitemap y devuelve 404 en sus rutas.');
        yield BooleanField::new('moduloBlogActivo', 'Módulo Blog')->hideOnIndex();
        yield BooleanField::new('moduloGaleriaActivo', 'Módulo Galería')->hideOnIndex();
        yield BooleanField::new('moduloPaginasActivo', 'Módulo Páginas y Bloques')->hideOnIndex();
        yield BooleanField::new('moduloContenidosActivo', 'Módulo Tipos de Contenido')->hideOnIndex();
        yield BooleanField::new('moduloTaxonomiasActivo', 'Módulo Taxonomías')->hideOnIndex();
        yield BooleanField::new('moduloMediosActivo', 'Módulo Biblioteca de Medios')->hideOnIndex();

        yield FormField::addFieldset('Apariencia y Colores de Marca')
            ->setHelp('Sobrescribe los colores del tema automáticamente mediante variables CSS sin recompilar estilos.');
        yield ColorField::new('colorPrimario', 'Color primario')->hideOnIndex();
        yield ColorField::new('colorPrimarioOscuro', 'Color primario oscuro (footer/banners)')->hideOnIndex();
        yield ColorField::new('colorAcento', 'Color acento (botones y enlaces)')->hideOnIndex();
        yield ColorField::new('colorFondo', 'Color de fondo base')->hideOnIndex();

        yield FormField::addFieldset('Páginas de Error Personalizadas (404, 403, 500)')
            ->setHelp('Personaliza los textos mostrados en errores del sitio. Puedes previsualizarlos en desarrollo en /_error/404, /_error/403 y /_error/500.');
        yield TextField::new('error404Titulo', 'Título Error 404 (No encontrado)')->hideOnIndex();
        yield TextareaField::new('error404Mensaje', 'Mensaje Error 404')->setRequired(false)->hideOnIndex();
        yield TextField::new('error403Titulo', 'Título Error 403 (Acceso denegado)')->hideOnIndex();
        yield TextareaField::new('error403Mensaje', 'Mensaje Error 403')->setRequired(false)->hideOnIndex();
        yield TextField::new('error500Titulo', 'Título Error 500 (Error del servidor)')->hideOnIndex();
        yield TextareaField::new('error500Mensaje', 'Mensaje Error 500')->setRequired(false)->hideOnIndex();
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof ConfiguracionSitio) {
            $entityInstance->setActualizadoEn(new \DateTimeImmutable());
        }

        parent::updateEntity($entityManager, $entityInstance);
    }
}
