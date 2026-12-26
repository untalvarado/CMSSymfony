<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migración inicial unificada y portable (SQLite en local y MySQL/MariaDB en producción).
 */
final class Version20261226060000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Esquema inicial completo y portable del CMS modular (SQLite y MySQL/MariaDB)';
    }

    public function up(Schema $schema): void
    {
        $albumesGaleria = $schema->createTable('albumes_galeria');
        $albumesGaleria->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $albumesGaleria->addColumn('titulo', 'string', ['length' => 160, 'notnull' => true]);
        $albumesGaleria->addColumn('slug', 'string', ['length' => 180, 'notnull' => true]);
        $albumesGaleria->addColumn('descripcion', 'text', ['notnull' => false]);
        $albumesGaleria->addColumn('meta_titulo', 'string', ['length' => 160, 'notnull' => false]);
        $albumesGaleria->addColumn('meta_descripcion', 'string', ['length' => 320, 'notnull' => false]);
        $albumesGaleria->addColumn('fecha_evento', 'date_immutable', ['notnull' => false]);
        $albumesGaleria->addColumn('imagen_portada', 'string', ['length' => 255, 'notnull' => false]);
        $albumesGaleria->addColumn('imagen_por_defecto', 'string', ['length' => 255, 'notnull' => false]);
        $albumesGaleria->addColumn('orden', 'integer', ['notnull' => true]);
        $albumesGaleria->addColumn('publicado', 'boolean', ['notnull' => true]);
        $albumesGaleria->addColumn('creado_en', 'datetime_immutable', ['notnull' => true]);
        $albumesGaleria->setPrimaryKey(['id']);
        $albumesGaleria->addUniqueIndex(['slug'], 'UNIQ_B5A21E9F989D9B62');

        $albumesGaleriaTerminos = $schema->createTable('albumes_galeria_terminos');
        $albumesGaleriaTerminos->addColumn('album_galeria_id', 'integer', ['notnull' => true]);
        $albumesGaleriaTerminos->addColumn('termino_taxonomia_id', 'integer', ['notnull' => true]);
        $albumesGaleriaTerminos->setPrimaryKey(['album_galeria_id', 'termino_taxonomia_id']);
        $albumesGaleriaTerminos->addIndex(['album_galeria_id'], 'IDX_541E9E2D53112B9');
        $albumesGaleriaTerminos->addIndex(['termino_taxonomia_id'], 'IDX_541E9E2D9BC043FA');

        $archivosMedios = $schema->createTable('archivos_medios');
        $archivosMedios->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $archivosMedios->addColumn('titulo', 'string', ['length' => 160, 'notnull' => true]);
        $archivosMedios->addColumn('archivo', 'string', ['length' => 255, 'notnull' => false]);
        $archivosMedios->addColumn('texto_alt', 'string', ['length' => 220, 'notnull' => false]);
        $archivosMedios->addColumn('carpeta', 'string', ['length' => 60, 'notnull' => true]);
        $archivosMedios->addColumn('mime_type', 'string', ['length' => 100, 'notnull' => false]);
        $archivosMedios->addColumn('tamano_bytes', 'integer', ['notnull' => false]);
        $archivosMedios->addColumn('ancho_px', 'integer', ['notnull' => false]);
        $archivosMedios->addColumn('alto_px', 'integer', ['notnull' => false]);
        $archivosMedios->addColumn('creado_en', 'datetime_immutable', ['notnull' => true]);
        $archivosMedios->addColumn('actualizado_en', 'datetime_immutable', ['notnull' => true]);
        $archivosMedios->setPrimaryKey(['id']);

        $archivosMediosTerminos = $schema->createTable('archivos_medios_terminos');
        $archivosMediosTerminos->addColumn('archivo_medio_id', 'integer', ['notnull' => true]);
        $archivosMediosTerminos->addColumn('termino_taxonomia_id', 'integer', ['notnull' => true]);
        $archivosMediosTerminos->setPrimaryKey(['archivo_medio_id', 'termino_taxonomia_id']);
        $archivosMediosTerminos->addIndex(['archivo_medio_id'], 'IDX_39407FE8300DF5E3');
        $archivosMediosTerminos->addIndex(['termino_taxonomia_id'], 'IDX_39407FE89BC043FA');

        $articulosBlog = $schema->createTable('articulos_blog');
        $articulosBlog->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $articulosBlog->addColumn('titulo', 'string', ['length' => 200, 'notnull' => true]);
        $articulosBlog->addColumn('slug', 'string', ['length' => 220, 'notnull' => true]);
        $articulosBlog->addColumn('extracto', 'text', ['notnull' => true]);
        $articulosBlog->addColumn('contenido', 'text', ['notnull' => true]);
        $articulosBlog->addColumn('imagen_portada', 'string', ['length' => 255, 'notnull' => false]);
        $articulosBlog->addColumn('imagen_por_defecto', 'string', ['length' => 255, 'notnull' => false]);
        $articulosBlog->addColumn('autor_nombre', 'string', ['length' => 120, 'notnull' => true]);
        $articulosBlog->addColumn('meta_titulo', 'string', ['length' => 160, 'notnull' => false]);
        $articulosBlog->addColumn('meta_descripcion', 'string', ['length' => 320, 'notnull' => false]);
        $articulosBlog->addColumn('resumen_clave', 'text', ['notnull' => false]);
        $articulosBlog->addColumn('destacado', 'boolean', ['notnull' => true]);
        $articulosBlog->addColumn('publicado', 'boolean', ['notnull' => true]);
        $articulosBlog->addColumn('publicado_en', 'datetime_immutable', ['notnull' => true]);
        $articulosBlog->addColumn('creado_en', 'datetime_immutable', ['notnull' => true]);
        $articulosBlog->addColumn('actualizado_en', 'datetime_immutable', ['notnull' => true]);
        $articulosBlog->addColumn('medio_portada_id', 'integer', ['notnull' => false]);
        $articulosBlog->addColumn('categoria_id', 'integer', ['notnull' => false]);
        $articulosBlog->setPrimaryKey(['id']);
        $articulosBlog->addUniqueIndex(['slug'], 'UNIQ_BAEED55A989D9B62');
        $articulosBlog->addIndex(['medio_portada_id'], 'IDX_BAEED55A36DF5DF2');
        $articulosBlog->addIndex(['categoria_id'], 'IDX_BAEED55A3397707A');

        $articulosBlogTerminos = $schema->createTable('articulos_blog_terminos');
        $articulosBlogTerminos->addColumn('articulo_blog_id', 'integer', ['notnull' => true]);
        $articulosBlogTerminos->addColumn('termino_taxonomia_id', 'integer', ['notnull' => true]);
        $articulosBlogTerminos->setPrimaryKey(['articulo_blog_id', 'termino_taxonomia_id']);
        $articulosBlogTerminos->addIndex(['articulo_blog_id'], 'IDX_F37F2E93FCDF7AD7');
        $articulosBlogTerminos->addIndex(['termino_taxonomia_id'], 'IDX_F37F2E939BC043FA');

        $bloquesContenido = $schema->createTable('bloques_contenido');
        $bloquesContenido->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $bloquesContenido->addColumn('codigo', 'string', ['length' => 80, 'notnull' => false]);
        $bloquesContenido->addColumn('pagina', 'string', ['length' => 40, 'notnull' => true]);
        $bloquesContenido->addColumn('tipo', 'string', ['length' => 40, 'notnull' => true]);
        $bloquesContenido->addColumn('estilo_fondo', 'string', ['length' => 30, 'notnull' => true]);
        $bloquesContenido->addColumn('orden', 'integer', ['notnull' => true]);
        $bloquesContenido->addColumn('etiqueta', 'string', ['length' => 120, 'notnull' => false]);
        $bloquesContenido->addColumn('titulo', 'string', ['length' => 200, 'notnull' => true]);
        $bloquesContenido->addColumn('subtitulo', 'text', ['notnull' => false]);
        $bloquesContenido->addColumn('contenido', 'text', ['notnull' => false]);
        $bloquesContenido->addColumn('imagen', 'string', ['length' => 255, 'notnull' => false]);
        $bloquesContenido->addColumn('imagen_por_defecto', 'string', ['length' => 255, 'notnull' => false]);
        $bloquesContenido->addColumn('imagen_nota_titulo', 'string', ['length' => 120, 'notnull' => false]);
        $bloquesContenido->addColumn('imagen_nota_texto', 'text', ['notnull' => false]);
        $bloquesContenido->addColumn('boton_principal_texto', 'string', ['length' => 80, 'notnull' => false]);
        $bloquesContenido->addColumn('boton_principal_url', 'string', ['length' => 255, 'notnull' => false]);
        $bloquesContenido->addColumn('boton_secundario_texto', 'string', ['length' => 80, 'notnull' => false]);
        $bloquesContenido->addColumn('boton_secundario_url', 'string', ['length' => 255, 'notnull' => false]);
        $bloquesContenido->addColumn('items', 'text', ['notnull' => false]);
        $bloquesContenido->addColumn('activo', 'boolean', ['notnull' => true]);
        $bloquesContenido->addColumn('actualizado_en', 'datetime_immutable', ['notnull' => true]);
        $bloquesContenido->addColumn('pagina_personalizada_id', 'integer', ['notnull' => false]);
        $bloquesContenido->addColumn('medio_id', 'integer', ['notnull' => false]);
        $bloquesContenido->setPrimaryKey(['id']);
        $bloquesContenido->addUniqueIndex(['codigo'], 'UNIQ_9FD8AC1F20332D99');
        $bloquesContenido->addIndex(['pagina_personalizada_id'], 'IDX_9FD8AC1FCB456512');
        $bloquesContenido->addIndex(['medio_id'], 'IDX_9FD8AC1FA40AA46');

        $categoriasBlog = $schema->createTable('categorias_blog');
        $categoriasBlog->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $categoriasBlog->addColumn('nombre', 'string', ['length' => 100, 'notnull' => true]);
        $categoriasBlog->addColumn('slug', 'string', ['length' => 120, 'notnull' => true]);
        $categoriasBlog->addColumn('descripcion', 'string', ['length' => 255, 'notnull' => false]);
        $categoriasBlog->addColumn('orden', 'integer', ['notnull' => true]);
        $categoriasBlog->addColumn('activa', 'boolean', ['notnull' => true]);
        $categoriasBlog->setPrimaryKey(['id']);
        $categoriasBlog->addUniqueIndex(['slug'], 'UNIQ_EC692DD6989D9B62');

        $configuracionSitio = $schema->createTable('configuracion_sitio');
        $configuracionSitio->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $configuracionSitio->addColumn('nombre_sitio', 'string', ['length' => 120, 'notnull' => true]);
        $configuracionSitio->addColumn('lema', 'string', ['length' => 160, 'notnull' => true]);
        $configuracionSitio->addColumn('descripcion_seo', 'text', ['notnull' => true]);
        $configuracionSitio->addColumn('logo_header', 'string', ['length' => 255, 'notnull' => false]);
        $configuracionSitio->addColumn('altura_logo_header', 'integer', ['notnull' => true]);
        $configuracionSitio->addColumn('logo_footer', 'string', ['length' => 255, 'notnull' => false]);
        $configuracionSitio->addColumn('altura_logo_footer', 'integer', ['notnull' => true]);
        $configuracionSitio->addColumn('favicon', 'string', ['length' => 255, 'notnull' => false]);
        $configuracionSitio->addColumn('favicon_admin', 'string', ['length' => 255, 'notnull' => false]);
        $configuracionSitio->addColumn('descripcion_footer', 'text', ['notnull' => true]);
        $configuracionSitio->addColumn('titulo_columna_footer1', 'string', ['length' => 80, 'notnull' => true]);
        $configuracionSitio->addColumn('titulo_columna_footer2', 'string', ['length' => 80, 'notnull' => true]);
        $configuracionSitio->addColumn('texto_copyright', 'string', ['length' => 180, 'notnull' => true]);
        $configuracionSitio->addColumn('texto_pie_derecho', 'string', ['length' => 180, 'notnull' => true]);
        $configuracionSitio->addColumn('mostrar_boton_header', 'boolean', ['notnull' => true]);
        $configuracionSitio->addColumn('texto_boton_header', 'string', ['length' => 60, 'notnull' => true]);
        $configuracionSitio->addColumn('url_boton_header', 'string', ['length' => 255, 'notnull' => true]);
        $configuracionSitio->addColumn('url_facebook', 'string', ['length' => 255, 'notnull' => false]);
        $configuracionSitio->addColumn('url_instagram', 'string', ['length' => 255, 'notnull' => false]);
        $configuracionSitio->addColumn('url_youtube', 'string', ['length' => 255, 'notnull' => false]);
        $configuracionSitio->addColumn('url_patreon', 'string', ['length' => 255, 'notnull' => false]);
        $configuracionSitio->addColumn('modulo_blog_activo', 'boolean', ['notnull' => true, 'default' => true]);
        $configuracionSitio->addColumn('modulo_galeria_activo', 'boolean', ['notnull' => true, 'default' => true]);
        $configuracionSitio->addColumn('modulo_paginas_activo', 'boolean', ['notnull' => true, 'default' => true]);
        $configuracionSitio->addColumn('modulo_contenidos_activo', 'boolean', ['notnull' => true, 'default' => true]);
        $configuracionSitio->addColumn('modulo_taxonomias_activo', 'boolean', ['notnull' => true, 'default' => true]);
        $configuracionSitio->addColumn('modulo_medios_activo', 'boolean', ['notnull' => true, 'default' => true]);
        $configuracionSitio->addColumn('color_primario', 'string', ['length' => 20, 'notnull' => true, 'default' => '#1E3A5F']);
        $configuracionSitio->addColumn('color_primario_oscuro', 'string', ['length' => 20, 'notnull' => true, 'default' => '#0F172A']);
        $configuracionSitio->addColumn('color_acento', 'string', ['length' => 20, 'notnull' => true, 'default' => '#2563EB']);
        $configuracionSitio->addColumn('color_fondo', 'string', ['length' => 20, 'notnull' => true, 'default' => '#F8FAFC']);
        $configuracionSitio->addColumn('error404_titulo', 'string', ['length' => 140, 'notnull' => true, 'default' => 'Página no encontrada']);
        $configuracionSitio->addColumn('error404_mensaje', 'text', ['notnull' => false]);
        $configuracionSitio->addColumn('error403_titulo', 'string', ['length' => 140, 'notnull' => true, 'default' => 'Acceso restringido']);
        $configuracionSitio->addColumn('error403_mensaje', 'text', ['notnull' => false]);
        $configuracionSitio->addColumn('error500_titulo', 'string', ['length' => 140, 'notnull' => true, 'default' => 'Ocurrió un error inesperado']);
        $configuracionSitio->addColumn('error500_mensaje', 'text', ['notnull' => false]);
        $configuracionSitio->addColumn('actualizado_en', 'datetime_immutable', ['notnull' => true]);
        $configuracionSitio->setPrimaryKey(['id']);

        $elementosMenu = $schema->createTable('elementos_menu');
        $elementosMenu->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $elementosMenu->addColumn('etiqueta', 'string', ['length' => 80, 'notnull' => true]);
        $elementosMenu->addColumn('ubicacion', 'string', ['length' => 30, 'notnull' => true]);
        $elementosMenu->addColumn('ruta_interna', 'string', ['length' => 80, 'notnull' => false]);
        $elementosMenu->addColumn('url_externa', 'string', ['length' => 255, 'notnull' => false]);
        $elementosMenu->addColumn('abrir_nueva_pestana', 'boolean', ['notnull' => true]);
        $elementosMenu->addColumn('orden', 'integer', ['notnull' => true]);
        $elementosMenu->addColumn('activo', 'boolean', ['notnull' => true]);
        $elementosMenu->addColumn('pagina_personalizada_id', 'integer', ['notnull' => false]);
        $elementosMenu->addColumn('tipo_contenido_id', 'integer', ['notnull' => false]);
        $elementosMenu->setPrimaryKey(['id']);
        $elementosMenu->addIndex(['pagina_personalizada_id'], 'IDX_FB02CF9FCB456512');
        $elementosMenu->addIndex(['tipo_contenido_id'], 'IDX_FB02CF9FCC890F7C');

        $entradasContenido = $schema->createTable('entradas_contenido');
        $entradasContenido->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $entradasContenido->addColumn('titulo', 'string', ['length' => 200, 'notnull' => true]);
        $entradasContenido->addColumn('slug', 'string', ['length' => 220, 'notnull' => true]);
        $entradasContenido->addColumn('extracto', 'text', ['notnull' => false]);
        $entradasContenido->addColumn('contenido', 'text', ['notnull' => false]);
        $entradasContenido->addColumn('imagen_portada', 'string', ['length' => 255, 'notnull' => false]);
        $entradasContenido->addColumn('fecha_referencia', 'date_immutable', ['notnull' => false]);
        $entradasContenido->addColumn('enlace_externo_texto', 'string', ['length' => 100, 'notnull' => false]);
        $entradasContenido->addColumn('enlace_externo_url', 'string', ['length' => 255, 'notnull' => false]);
        $entradasContenido->addColumn('atributos_extra', 'text', ['notnull' => false]);
        $entradasContenido->addColumn('resumen_clave', 'text', ['notnull' => false]);
        $entradasContenido->addColumn('meta_titulo', 'string', ['length' => 160, 'notnull' => false]);
        $entradasContenido->addColumn('meta_descripcion', 'string', ['length' => 320, 'notnull' => false]);
        $entradasContenido->addColumn('destacado', 'boolean', ['notnull' => true]);
        $entradasContenido->addColumn('orden', 'integer', ['notnull' => true]);
        $entradasContenido->addColumn('publicado', 'boolean', ['notnull' => true]);
        $entradasContenido->addColumn('creado_en', 'datetime_immutable', ['notnull' => true]);
        $entradasContenido->addColumn('actualizado_en', 'datetime_immutable', ['notnull' => true]);
        $entradasContenido->addColumn('tipo_contenido_id', 'integer', ['notnull' => true]);
        $entradasContenido->addColumn('medio_portada_id', 'integer', ['notnull' => false]);
        $entradasContenido->setPrimaryKey(['id']);
        $entradasContenido->addUniqueIndex(['tipo_contenido_id', 'slug'], 'UNIQ_ENTRADA_TIPO_SLUG');
        $entradasContenido->addIndex(['tipo_contenido_id'], 'IDX_867867D7CC890F7C');
        $entradasContenido->addIndex(['medio_portada_id'], 'IDX_867867D736DF5DF2');

        $entradasContenidoTerminos = $schema->createTable('entradas_contenido_terminos');
        $entradasContenidoTerminos->addColumn('entrada_contenido_id', 'integer', ['notnull' => true]);
        $entradasContenidoTerminos->addColumn('termino_taxonomia_id', 'integer', ['notnull' => true]);
        $entradasContenidoTerminos->setPrimaryKey(['entrada_contenido_id', 'termino_taxonomia_id']);
        $entradasContenidoTerminos->addIndex(['entrada_contenido_id'], 'IDX_F169C81E2AE0D41');
        $entradasContenidoTerminos->addIndex(['termino_taxonomia_id'], 'IDX_F169C819BC043FA');

        $fotosGaleria = $schema->createTable('fotos_galeria');
        $fotosGaleria->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $fotosGaleria->addColumn('archivo', 'string', ['length' => 255, 'notnull' => false]);
        $fotosGaleria->addColumn('ruta_estatica', 'string', ['length' => 255, 'notnull' => false]);
        $fotosGaleria->addColumn('titulo', 'string', ['length' => 140, 'notnull' => false]);
        $fotosGaleria->addColumn('pie_de_foto', 'string', ['length' => 255, 'notnull' => false]);
        $fotosGaleria->addColumn('orden', 'integer', ['notnull' => true]);
        $fotosGaleria->addColumn('publicado', 'boolean', ['notnull' => true]);
        $fotosGaleria->addColumn('creado_en', 'datetime_immutable', ['notnull' => true]);
        $fotosGaleria->addColumn('album_id', 'integer', ['notnull' => true]);
        $fotosGaleria->setPrimaryKey(['id']);
        $fotosGaleria->addIndex(['album_id'], 'IDX_D4E7DE791137ABCF');

        $paginas = $schema->createTable('paginas');
        $paginas->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $paginas->addColumn('titulo', 'string', ['length' => 160, 'notnull' => true]);
        $paginas->addColumn('slug', 'string', ['length' => 140, 'notnull' => true]);
        $paginas->addColumn('subtitulo', 'text', ['notnull' => false]);
        $paginas->addColumn('contenido', 'text', ['notnull' => false]);
        $paginas->addColumn('meta_titulo', 'string', ['length' => 160, 'notnull' => false]);
        $paginas->addColumn('meta_descripcion', 'string', ['length' => 320, 'notnull' => false]);
        $paginas->addColumn('mostrar_cabecera', 'boolean', ['notnull' => true]);
        $paginas->addColumn('publicada', 'boolean', ['notnull' => true]);
        $paginas->addColumn('creada_en', 'datetime_immutable', ['notnull' => true]);
        $paginas->addColumn('actualizada_en', 'datetime_immutable', ['notnull' => true]);
        $paginas->setPrimaryKey(['id']);
        $paginas->addUniqueIndex(['slug'], 'UNIQ_28335C34989D9B62');

        $taxonomias = $schema->createTable('taxonomias');
        $taxonomias->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $taxonomias->addColumn('nombre', 'string', ['length' => 100, 'notnull' => true]);
        $taxonomias->addColumn('slug', 'string', ['length' => 120, 'notnull' => true]);
        $taxonomias->addColumn('descripcion', 'text', ['notnull' => false]);
        $taxonomias->addColumn('jerarquica', 'boolean', ['notnull' => true]);
        $taxonomias->addColumn('aplica_ablog', 'boolean', ['notnull' => true]);
        $taxonomias->addColumn('aplica_agaleria', 'boolean', ['notnull' => true]);
        $taxonomias->addColumn('aplica_acontenidos', 'boolean', ['notnull' => true]);
        $taxonomias->addColumn('orden', 'integer', ['notnull' => true]);
        $taxonomias->addColumn('activa', 'boolean', ['notnull' => true]);
        $taxonomias->setPrimaryKey(['id']);
        $taxonomias->addUniqueIndex(['slug'], 'UNIQ_474745FD989D9B62');

        $terminosTaxonomia = $schema->createTable('terminos_taxonomia');
        $terminosTaxonomia->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $terminosTaxonomia->addColumn('nombre', 'string', ['length' => 120, 'notnull' => true]);
        $terminosTaxonomia->addColumn('slug', 'string', ['length' => 140, 'notnull' => true]);
        $terminosTaxonomia->addColumn('descripcion', 'text', ['notnull' => false]);
        $terminosTaxonomia->addColumn('orden', 'integer', ['notnull' => true]);
        $terminosTaxonomia->addColumn('activo', 'boolean', ['notnull' => true]);
        $terminosTaxonomia->addColumn('taxonomia_id', 'integer', ['notnull' => true]);
        $terminosTaxonomia->addColumn('padre_id', 'integer', ['notnull' => false]);
        $terminosTaxonomia->setPrimaryKey(['id']);
        $terminosTaxonomia->addUniqueIndex(['taxonomia_id', 'slug'], 'UNIQ_TERMINO_TAXONOMIA_SLUG');
        $terminosTaxonomia->addIndex(['taxonomia_id'], 'IDX_7B08CCC829CAB57C');
        $terminosTaxonomia->addIndex(['padre_id'], 'IDX_7B08CCC8613CEC58');

        $tiposContenido = $schema->createTable('tipos_contenido');
        $tiposContenido->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $tiposContenido->addColumn('nombre', 'string', ['length' => 100, 'notnull' => true]);
        $tiposContenido->addColumn('nombre_singular', 'string', ['length' => 100, 'notnull' => true]);
        $tiposContenido->addColumn('slug', 'string', ['length' => 120, 'notnull' => true]);
        $tiposContenido->addColumn('descripcion', 'text', ['notnull' => false]);
        $tiposContenido->addColumn('icono', 'string', ['length' => 60, 'notnull' => true]);
        $tiposContenido->addColumn('layout', 'string', ['length' => 30, 'notnull' => true]);
        $tiposContenido->addColumn('schema_tipo', 'string', ['length' => 40, 'notnull' => true]);
        $tiposContenido->addColumn('usa_portada', 'boolean', ['notnull' => true]);
        $tiposContenido->addColumn('usa_fecha', 'boolean', ['notnull' => true]);
        $tiposContenido->addColumn('usa_enlace_externo', 'boolean', ['notnull' => true]);
        $tiposContenido->addColumn('usa_resumen_geo', 'boolean', ['notnull' => true]);
        $tiposContenido->addColumn('usa_atributos_extra', 'boolean', ['notnull' => true]);
        $tiposContenido->addColumn('mostrar_en_menu_admin', 'boolean', ['notnull' => true]);
        $tiposContenido->addColumn('orden', 'integer', ['notnull' => true]);
        $tiposContenido->addColumn('activo', 'boolean', ['notnull' => true]);
        $tiposContenido->addColumn('creado_en', 'datetime_immutable', ['notnull' => true]);
        $tiposContenido->addColumn('actualizado_en', 'datetime_immutable', ['notnull' => true]);
        $tiposContenido->setPrimaryKey(['id']);
        $tiposContenido->addUniqueIndex(['slug'], 'UNIQ_803B875A989D9B62');

        $usuarios = $schema->createTable('usuarios');
        $usuarios->addColumn('id', 'integer', ['notnull' => true, 'autoincrement' => true]);
        $usuarios->addColumn('email', 'string', ['length' => 180, 'notnull' => true]);
        $usuarios->addColumn('nombre', 'string', ['length' => 120, 'notnull' => true]);
        $usuarios->addColumn('roles', 'json', ['notnull' => true]);
        $usuarios->addColumn('password', 'string', ['length' => 255, 'notnull' => true]);
        $usuarios->addColumn('activo', 'boolean', ['notnull' => true]);
        $usuarios->addColumn('creado_en', 'datetime_immutable', ['notnull' => true]);
        $usuarios->setPrimaryKey(['id']);
        $usuarios->addUniqueIndex(['email'], 'UNIQ_USUARIOS_EMAIL');

        // Claves foráneas (compatibles con SQLite y MySQL/MariaDB)
        $albumesGaleriaTerminos->addForeignKeyConstraint('albumes_galeria', ['album_galeria_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_541E9E2D53112B9');
        $albumesGaleriaTerminos->addForeignKeyConstraint('terminos_taxonomia', ['termino_taxonomia_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_541E9E2D9BC043FA');
        $archivosMediosTerminos->addForeignKeyConstraint('archivos_medios', ['archivo_medio_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_39407FE8300DF5E3');
        $archivosMediosTerminos->addForeignKeyConstraint('terminos_taxonomia', ['termino_taxonomia_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_39407FE89BC043FA');
        $articulosBlog->addForeignKeyConstraint('archivos_medios', ['medio_portada_id'], ['id'], ['onDelete' => 'SET NULL'], 'FK_BAEED55A36DF5DF2');
        $articulosBlog->addForeignKeyConstraint('categorias_blog', ['categoria_id'], ['id'], ['onDelete' => 'SET NULL'], 'FK_BAEED55A3397707A');
        $articulosBlogTerminos->addForeignKeyConstraint('articulos_blog', ['articulo_blog_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_F37F2E93FCDF7AD7');
        $articulosBlogTerminos->addForeignKeyConstraint('terminos_taxonomia', ['termino_taxonomia_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_F37F2E939BC043FA');
        $bloquesContenido->addForeignKeyConstraint('paginas', ['pagina_personalizada_id'], ['id'], ['onDelete' => 'SET NULL'], 'FK_9FD8AC1FCB456512');
        $bloquesContenido->addForeignKeyConstraint('archivos_medios', ['medio_id'], ['id'], ['onDelete' => 'SET NULL'], 'FK_9FD8AC1FA40AA46');
        $elementosMenu->addForeignKeyConstraint('paginas', ['pagina_personalizada_id'], ['id'], ['onDelete' => 'SET NULL'], 'FK_FB02CF9FCB456512');
        $elementosMenu->addForeignKeyConstraint('tipos_contenido', ['tipo_contenido_id'], ['id'], ['onDelete' => 'SET NULL'], 'FK_FB02CF9FCC890F7C');
        $entradasContenido->addForeignKeyConstraint('tipos_contenido', ['tipo_contenido_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_867867D7CC890F7C');
        $entradasContenido->addForeignKeyConstraint('archivos_medios', ['medio_portada_id'], ['id'], ['onDelete' => 'SET NULL'], 'FK_867867D736DF5DF2');
        $entradasContenidoTerminos->addForeignKeyConstraint('entradas_contenido', ['entrada_contenido_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_F169C81E2AE0D41');
        $entradasContenidoTerminos->addForeignKeyConstraint('terminos_taxonomia', ['termino_taxonomia_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_F169C819BC043FA');
        $fotosGaleria->addForeignKeyConstraint('albumes_galeria', ['album_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_D4E7DE791137ABCF');
        $terminosTaxonomia->addForeignKeyConstraint('taxonomias', ['taxonomia_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_7B08CCC829CAB57C');
        $terminosTaxonomia->addForeignKeyConstraint('terminos_taxonomia', ['padre_id'], ['id'], ['onDelete' => 'SET NULL'], 'FK_7B08CCC8613CEC58');
    }

    public function down(Schema $schema): void
    {
        if ($schema->hasTable('usuarios')) {
            $schema->dropTable('usuarios');
        }
        if ($schema->hasTable('tipos_contenido')) {
            $schema->dropTable('tipos_contenido');
        }
        if ($schema->hasTable('terminos_taxonomia')) {
            $schema->dropTable('terminos_taxonomia');
        }
        if ($schema->hasTable('taxonomias')) {
            $schema->dropTable('taxonomias');
        }
        if ($schema->hasTable('paginas')) {
            $schema->dropTable('paginas');
        }
        if ($schema->hasTable('fotos_galeria')) {
            $schema->dropTable('fotos_galeria');
        }
        if ($schema->hasTable('entradas_contenido_terminos')) {
            $schema->dropTable('entradas_contenido_terminos');
        }
        if ($schema->hasTable('entradas_contenido')) {
            $schema->dropTable('entradas_contenido');
        }
        if ($schema->hasTable('elementos_menu')) {
            $schema->dropTable('elementos_menu');
        }
        if ($schema->hasTable('configuracion_sitio')) {
            $schema->dropTable('configuracion_sitio');
        }
        if ($schema->hasTable('categorias_blog')) {
            $schema->dropTable('categorias_blog');
        }
        if ($schema->hasTable('bloques_contenido')) {
            $schema->dropTable('bloques_contenido');
        }
        if ($schema->hasTable('articulos_blog_terminos')) {
            $schema->dropTable('articulos_blog_terminos');
        }
        if ($schema->hasTable('articulos_blog')) {
            $schema->dropTable('articulos_blog');
        }
        if ($schema->hasTable('archivos_medios_terminos')) {
            $schema->dropTable('archivos_medios_terminos');
        }
        if ($schema->hasTable('archivos_medios')) {
            $schema->dropTable('archivos_medios');
        }
        if ($schema->hasTable('albumes_galeria_terminos')) {
            $schema->dropTable('albumes_galeria_terminos');
        }
        if ($schema->hasTable('albumes_galeria')) {
            $schema->dropTable('albumes_galeria');
        }
    }
}
