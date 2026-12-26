<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226050128 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE albumes_galeria_terminos (album_galeria_id INTEGER NOT NULL, termino_taxonomia_id INTEGER NOT NULL, PRIMARY KEY (album_galeria_id, termino_taxonomia_id), CONSTRAINT FK_541E9E2D53112B9 FOREIGN KEY (album_galeria_id) REFERENCES albumes_galeria (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_541E9E2D9BC043FA FOREIGN KEY (termino_taxonomia_id) REFERENCES terminos_taxonomia (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_541E9E2D53112B9 ON albumes_galeria_terminos (album_galeria_id)');
        $this->addSql('CREATE INDEX IDX_541E9E2D9BC043FA ON albumes_galeria_terminos (termino_taxonomia_id)');
        $this->addSql('CREATE TABLE articulos_blog_terminos (articulo_blog_id INTEGER NOT NULL, termino_taxonomia_id INTEGER NOT NULL, PRIMARY KEY (articulo_blog_id, termino_taxonomia_id), CONSTRAINT FK_F37F2E93FCDF7AD7 FOREIGN KEY (articulo_blog_id) REFERENCES articulos_blog (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_F37F2E939BC043FA FOREIGN KEY (termino_taxonomia_id) REFERENCES terminos_taxonomia (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_F37F2E93FCDF7AD7 ON articulos_blog_terminos (articulo_blog_id)');
        $this->addSql('CREATE INDEX IDX_F37F2E939BC043FA ON articulos_blog_terminos (termino_taxonomia_id)');
        $this->addSql('CREATE TABLE entradas_contenido (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, titulo VARCHAR(200) NOT NULL, slug VARCHAR(220) NOT NULL, extracto CLOB DEFAULT NULL, contenido CLOB DEFAULT NULL, imagen_portada VARCHAR(255) DEFAULT NULL, fecha_referencia DATE DEFAULT NULL, enlace_externo_texto VARCHAR(100) DEFAULT NULL, enlace_externo_url VARCHAR(255) DEFAULT NULL, atributos_extra CLOB DEFAULT NULL, resumen_clave CLOB DEFAULT NULL, meta_titulo VARCHAR(160) DEFAULT NULL, meta_descripcion VARCHAR(320) DEFAULT NULL, destacado BOOLEAN NOT NULL, orden INTEGER NOT NULL, publicado BOOLEAN NOT NULL, creado_en DATETIME NOT NULL, actualizado_en DATETIME NOT NULL, tipo_contenido_id INTEGER NOT NULL, CONSTRAINT FK_867867D7CC890F7C FOREIGN KEY (tipo_contenido_id) REFERENCES tipos_contenido (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_ENTRADA_TIPO_SLUG ON entradas_contenido (tipo_contenido_id, slug)');
        $this->addSql('CREATE INDEX IDX_867867D7CC890F7C ON entradas_contenido (tipo_contenido_id)');
        $this->addSql('CREATE TABLE entradas_contenido_terminos (entrada_contenido_id INTEGER NOT NULL, termino_taxonomia_id INTEGER NOT NULL, PRIMARY KEY (entrada_contenido_id, termino_taxonomia_id), CONSTRAINT FK_F169C81E2AE0D41 FOREIGN KEY (entrada_contenido_id) REFERENCES entradas_contenido (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_F169C819BC043FA FOREIGN KEY (termino_taxonomia_id) REFERENCES terminos_taxonomia (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_F169C81E2AE0D41 ON entradas_contenido_terminos (entrada_contenido_id)');
        $this->addSql('CREATE INDEX IDX_F169C819BC043FA ON entradas_contenido_terminos (termino_taxonomia_id)');
        $this->addSql('CREATE TABLE taxonomias (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, slug VARCHAR(120) NOT NULL, descripcion CLOB DEFAULT NULL, jerarquica BOOLEAN NOT NULL, aplica_ablog BOOLEAN NOT NULL, aplica_agaleria BOOLEAN NOT NULL, aplica_acontenidos BOOLEAN NOT NULL, orden INTEGER NOT NULL, activa BOOLEAN NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_474745FD989D9B62 ON taxonomias (slug)');
        $this->addSql('CREATE TABLE terminos_taxonomia (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nombre VARCHAR(120) NOT NULL, slug VARCHAR(140) NOT NULL, descripcion CLOB DEFAULT NULL, orden INTEGER NOT NULL, activo BOOLEAN NOT NULL, taxonomia_id INTEGER NOT NULL, padre_id INTEGER DEFAULT NULL, CONSTRAINT FK_7B08CCC829CAB57C FOREIGN KEY (taxonomia_id) REFERENCES taxonomias (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_7B08CCC8613CEC58 FOREIGN KEY (padre_id) REFERENCES terminos_taxonomia (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_TERMINO_TAXONOMIA_SLUG ON terminos_taxonomia (taxonomia_id, slug)');
        $this->addSql('CREATE INDEX IDX_7B08CCC829CAB57C ON terminos_taxonomia (taxonomia_id)');
        $this->addSql('CREATE INDEX IDX_7B08CCC8613CEC58 ON terminos_taxonomia (padre_id)');
        $this->addSql('CREATE TABLE tipos_contenido (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, nombre_singular VARCHAR(100) NOT NULL, slug VARCHAR(120) NOT NULL, descripcion CLOB DEFAULT NULL, icono VARCHAR(60) NOT NULL, layout VARCHAR(30) NOT NULL, schema_tipo VARCHAR(40) NOT NULL, usa_portada BOOLEAN NOT NULL, usa_fecha BOOLEAN NOT NULL, usa_enlace_externo BOOLEAN NOT NULL, usa_resumen_geo BOOLEAN NOT NULL, usa_atributos_extra BOOLEAN NOT NULL, mostrar_en_menu_admin BOOLEAN NOT NULL, orden INTEGER NOT NULL, activo BOOLEAN NOT NULL, creado_en DATETIME NOT NULL, actualizado_en DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_803B875A989D9B62 ON tipos_contenido (slug)');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN modulo_blog_activo BOOLEAN DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN modulo_galeria_activo BOOLEAN DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN modulo_paginas_activo BOOLEAN DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN modulo_contenidos_activo BOOLEAN DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN modulo_taxonomias_activo BOOLEAN DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN color_primario VARCHAR(20) DEFAULT \'#1E3A5F\' NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN color_primario_oscuro VARCHAR(20) DEFAULT \'#0F172A\' NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN color_acento VARCHAR(20) DEFAULT \'#2563EB\' NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN color_fondo VARCHAR(20) DEFAULT \'#F8FAFC\' NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN error404_titulo VARCHAR(140) DEFAULT \'Página no encontrada\' NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN error404_mensaje CLOB DEFAULT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN error403_titulo VARCHAR(140) DEFAULT \'Acceso restringido\' NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN error403_mensaje CLOB DEFAULT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN error500_titulo VARCHAR(140) DEFAULT \'Ocurrió un error inesperado\' NOT NULL');
        $this->addSql('ALTER TABLE configuracion_sitio ADD COLUMN error500_mensaje CLOB DEFAULT NULL');
        $this->addSql('CREATE TEMPORARY TABLE __temp__elementos_menu AS SELECT id, etiqueta, ubicacion, ruta_interna, url_externa, abrir_nueva_pestana, orden, activo, pagina_personalizada_id FROM elementos_menu');
        $this->addSql('DROP TABLE elementos_menu');
        $this->addSql('CREATE TABLE elementos_menu (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, etiqueta VARCHAR(80) NOT NULL, ubicacion VARCHAR(30) NOT NULL, ruta_interna VARCHAR(80) DEFAULT NULL, url_externa VARCHAR(255) DEFAULT NULL, abrir_nueva_pestana BOOLEAN NOT NULL, orden INTEGER NOT NULL, activo BOOLEAN NOT NULL, pagina_personalizada_id INTEGER DEFAULT NULL, tipo_contenido_id INTEGER DEFAULT NULL, CONSTRAINT FK_FB02CF9FCB456512 FOREIGN KEY (pagina_personalizada_id) REFERENCES paginas (id) ON UPDATE NO ACTION ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_FB02CF9FCC890F7C FOREIGN KEY (tipo_contenido_id) REFERENCES tipos_contenido (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO elementos_menu (id, etiqueta, ubicacion, ruta_interna, url_externa, abrir_nueva_pestana, orden, activo, pagina_personalizada_id) SELECT id, etiqueta, ubicacion, ruta_interna, url_externa, abrir_nueva_pestana, orden, activo, pagina_personalizada_id FROM __temp__elementos_menu');
        $this->addSql('DROP TABLE __temp__elementos_menu');
        $this->addSql('CREATE INDEX IDX_FB02CF9FCB456512 ON elementos_menu (pagina_personalizada_id)');
        $this->addSql('CREATE INDEX IDX_FB02CF9FCC890F7C ON elementos_menu (tipo_contenido_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE albumes_galeria_terminos');
        $this->addSql('DROP TABLE articulos_blog_terminos');
        $this->addSql('DROP TABLE entradas_contenido');
        $this->addSql('DROP TABLE entradas_contenido_terminos');
        $this->addSql('DROP TABLE taxonomias');
        $this->addSql('DROP TABLE terminos_taxonomia');
        $this->addSql('DROP TABLE tipos_contenido');
        $this->addSql('CREATE TEMPORARY TABLE __temp__configuracion_sitio AS SELECT id, nombre_sitio, lema, descripcion_seo, logo_header, altura_logo_header, logo_footer, altura_logo_footer, favicon, favicon_admin, descripcion_footer, titulo_columna_footer1, titulo_columna_footer2, texto_copyright, texto_pie_derecho, mostrar_boton_header, texto_boton_header, url_boton_header, url_facebook, url_instagram, url_youtube, url_patreon, actualizado_en FROM configuracion_sitio');
        $this->addSql('DROP TABLE configuracion_sitio');
        $this->addSql('CREATE TABLE configuracion_sitio (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nombre_sitio VARCHAR(120) NOT NULL, lema VARCHAR(160) NOT NULL, descripcion_seo CLOB NOT NULL, logo_header VARCHAR(255) DEFAULT NULL, altura_logo_header INTEGER NOT NULL, logo_footer VARCHAR(255) DEFAULT NULL, altura_logo_footer INTEGER NOT NULL, favicon VARCHAR(255) DEFAULT NULL, favicon_admin VARCHAR(255) DEFAULT NULL, descripcion_footer CLOB NOT NULL, titulo_columna_footer1 VARCHAR(80) NOT NULL, titulo_columna_footer2 VARCHAR(80) NOT NULL, texto_copyright VARCHAR(180) NOT NULL, texto_pie_derecho VARCHAR(180) NOT NULL, mostrar_boton_header BOOLEAN NOT NULL, texto_boton_header VARCHAR(60) NOT NULL, url_boton_header VARCHAR(255) NOT NULL, url_facebook VARCHAR(255) DEFAULT NULL, url_instagram VARCHAR(255) DEFAULT NULL, url_youtube VARCHAR(255) DEFAULT NULL, url_patreon VARCHAR(255) DEFAULT NULL, actualizado_en DATETIME NOT NULL)');
        $this->addSql('INSERT INTO configuracion_sitio (id, nombre_sitio, lema, descripcion_seo, logo_header, altura_logo_header, logo_footer, altura_logo_footer, favicon, favicon_admin, descripcion_footer, titulo_columna_footer1, titulo_columna_footer2, texto_copyright, texto_pie_derecho, mostrar_boton_header, texto_boton_header, url_boton_header, url_facebook, url_instagram, url_youtube, url_patreon, actualizado_en) SELECT id, nombre_sitio, lema, descripcion_seo, logo_header, altura_logo_header, logo_footer, altura_logo_footer, favicon, favicon_admin, descripcion_footer, titulo_columna_footer1, titulo_columna_footer2, texto_copyright, texto_pie_derecho, mostrar_boton_header, texto_boton_header, url_boton_header, url_facebook, url_instagram, url_youtube, url_patreon, actualizado_en FROM __temp__configuracion_sitio');
        $this->addSql('DROP TABLE __temp__configuracion_sitio');
        $this->addSql('CREATE TEMPORARY TABLE __temp__elementos_menu AS SELECT id, etiqueta, ubicacion, ruta_interna, url_externa, abrir_nueva_pestana, orden, activo, pagina_personalizada_id FROM elementos_menu');
        $this->addSql('DROP TABLE elementos_menu');
        $this->addSql('CREATE TABLE elementos_menu (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, etiqueta VARCHAR(80) NOT NULL, ubicacion VARCHAR(30) NOT NULL, ruta_interna VARCHAR(80) DEFAULT NULL, url_externa VARCHAR(255) DEFAULT NULL, abrir_nueva_pestana BOOLEAN NOT NULL, orden INTEGER NOT NULL, activo BOOLEAN NOT NULL, pagina_personalizada_id INTEGER DEFAULT NULL, CONSTRAINT FK_FB02CF9FCB456512 FOREIGN KEY (pagina_personalizada_id) REFERENCES paginas (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO elementos_menu (id, etiqueta, ubicacion, ruta_interna, url_externa, abrir_nueva_pestana, orden, activo, pagina_personalizada_id) SELECT id, etiqueta, ubicacion, ruta_interna, url_externa, abrir_nueva_pestana, orden, activo, pagina_personalizada_id FROM __temp__elementos_menu');
        $this->addSql('DROP TABLE __temp__elementos_menu');
        $this->addSql('CREATE INDEX IDX_FB02CF9FCB456512 ON elementos_menu (pagina_personalizada_id)');
    }
}
