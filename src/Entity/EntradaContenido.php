<?php

namespace App\Entity;

use App\Repository\EntradaContenidoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EntradaContenidoRepository::class)]
#[ORM\Table(name: 'entradas_contenido')]
#[ORM\UniqueConstraint(name: 'UNIQ_ENTRADA_TIPO_SLUG', columns: ['tipo_contenido_id', 'slug'])]
#[UniqueEntity(fields: ['tipoContenido', 'slug'], message: 'Ya existe una entrada con este slug en el mismo tipo de contenido.')]
class EntradaContenido
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'entradas')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Debes seleccionar un tipo de contenido.')]
    private ?TipoContenido $tipoContenido = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank(message: 'El título es obligatorio.')]
    private string $titulo = '';

    #[ORM\Column(length: 220)]
    #[Assert\Regex(pattern: '/^[a-z0-9-]*$/', message: 'El slug solo puede contener letras minúsculas, números y guiones.')]
    private string $slug = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $extracto = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $contenido = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imagenPortada = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?ArchivoMedio $medioPortada = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $fechaReferencia = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $enlaceExternoTexto = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $enlaceExternoUrl = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $atributosExtra = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $resumenClave = null;

    #[ORM\Column(length: 160, nullable: true)]
    private ?string $metaTitulo = null;

    #[ORM\Column(length: 320, nullable: true)]
    private ?string $metaDescripcion = null;

    #[ORM\Column]
    private bool $destacado = false;

    #[ORM\Column]
    private int $orden = 10;

    #[ORM\Column]
    private bool $publicado = true;

    #[ORM\Column]
    private \DateTimeImmutable $creadoEn;

    #[ORM\Column]
    private \DateTimeImmutable $actualizadoEn;

    /**
     * @var Collection<int, TerminoTaxonomia>
     */
    #[ORM\ManyToMany(targetEntity: TerminoTaxonomia::class)]
    #[ORM\JoinTable(name: 'entradas_contenido_terminos')]
    private Collection $terminos;

    public function __construct()
    {
        $now = new \DateTimeImmutable();
        $this->creadoEn = $now;
        $this->actualizadoEn = $now;
        $this->terminos = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getTipoContenido(): ?TipoContenido { return $this->tipoContenido; }
    public function setTipoContenido(?TipoContenido $v): static { $this->tipoContenido = $v; return $this; }
    public function getTitulo(): string { return $this->titulo; }
    public function setTitulo(string $v): static { $this->titulo = trim($v); return $this; }
    public function getSlug(): string { return $this->slug; }
    public function setSlug(?string $v): static { $this->slug = strtolower(trim((string) $v, " \t\n\r\0\x0B/")); return $this; }
    public function getExtracto(): ?string { return $this->extracto; }
    public function setExtracto(?string $v): static { $this->extracto = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function getContenido(): ?string { return $this->contenido; }
    public function setContenido(?string $v): static { $this->contenido = $v; return $this; }
    public function getImagenPortada(): ?string { return $this->imagenPortada; }
    public function setImagenPortada(?string $v): static { $this->imagenPortada = $v; return $this; }

    public function getMedioPortada(): ?ArchivoMedio { return $this->medioPortada; }
    public function setMedioPortada(?ArchivoMedio $v): static { $this->medioPortada = $v; return $this; }

    public function getImagenPublicPath(): ?string
    {
        if ($this->imagenPortada) {
            return 'uploads/contenidos/' . ltrim($this->imagenPortada, '/');
        }

        return $this->medioPortada?->getArchivoPublicPath();
    }

    public function getFechaReferencia(): ?\DateTimeImmutable { return $this->fechaReferencia; }

    public function setFechaReferencia(?\DateTimeInterface $v): static
    {
        $this->fechaReferencia = $v === null
            ? null
            : ($v instanceof \DateTimeImmutable ? $v : \DateTimeImmutable::createFromInterface($v));

        return $this;
    }

    public function getEnlaceExternoTexto(): ?string { return $this->enlaceExternoTexto; }
    public function setEnlaceExternoTexto(?string $v): static { $this->enlaceExternoTexto = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function getEnlaceExternoUrl(): ?string { return $this->enlaceExternoUrl; }
    public function setEnlaceExternoUrl(?string $v): static { $this->enlaceExternoUrl = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function getAtributosExtra(): ?string { return $this->atributosExtra; }
    public function setAtributosExtra(?string $v): static { $this->atributosExtra = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }

    /**
     * Convierte líneas "Clave | Valor" en arreglo estructurado.
     *
     * @return list<array{clave: string, valor: string}>
     */
    public function getAtributosEstructurados(): array
    {
        if ($this->atributosExtra === null) {
            return [];
        }

        $resultado = [];
        $lineas = preg_split('/\r\n|\r|\n/', $this->atributosExtra) ?: [];
        foreach ($lineas as $linea) {
            $linea = trim($linea);
            if ($linea === '') {
                continue;
            }
            $partes = array_map('trim', explode('|', $linea, 2));
            if (count($partes) === 2 && $partes[0] !== '' && $partes[1] !== '') {
                $resultado[] = ['clave' => $partes[0], 'valor' => $partes[1]];
            }
        }

        return $resultado;
    }

    public function getResumenClave(): ?string { return $this->resumenClave; }
    public function setResumenClave(?string $v): static { $this->resumenClave = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }

    /**
     * @return list<string>
     */
    public function getPuntosClaveLista(): array
    {
        if ($this->resumenClave === null) {
            return [];
        }

        $lineas = preg_split('/\r\n|\r|\n/', $this->resumenClave) ?: [];

        return array_values(array_filter(array_map('trim', $lineas), static fn (string $l): bool => $l !== ''));
    }

    public function getMetaTitulo(): ?string { return $this->metaTitulo; }
    public function setMetaTitulo(?string $v): static { $this->metaTitulo = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function getMetaDescripcion(): ?string { return $this->metaDescripcion; }
    public function setMetaDescripcion(?string $v): static { $this->metaDescripcion = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function isDestacado(): bool { return $this->destacado; }
    public function setDestacado(bool $v): static { $this->destacado = $v; return $this; }
    public function getOrden(): int { return $this->orden; }
    public function setOrden(int $v): static { $this->orden = $v; return $this; }
    public function isPublicado(): bool { return $this->publicado; }
    public function setPublicado(bool $v): static { $this->publicado = $v; return $this; }
    public function getCreadoEn(): \DateTimeImmutable { return $this->creadoEn; }
    public function getActualizadoEn(): \DateTimeImmutable { return $this->actualizadoEn; }
    public function setActualizadoEn(\DateTimeImmutable $v): static { $this->actualizadoEn = $v; return $this; }

    /**
     * @return Collection<int, TerminoTaxonomia>
     */
    public function getTerminos(): Collection { return $this->terminos; }

    public function addTermino(TerminoTaxonomia $termino): static
    {
        if (!$this->terminos->contains($termino)) {
            $this->terminos->add($termino);
        }

        return $this;
    }

    public function removeTermino(TerminoTaxonomia $termino): static
    {
        $this->terminos->removeElement($termino);

        return $this;
    }

    public function getRutaPublica(): string
    {
        $tipoSlug = $this->tipoContenido?->getSlug() ?? 'contenido';

        return sprintf('/%s/%s', ltrim($tipoSlug, '/'), ltrim($this->slug, '/'));
    }

    public function getSeoTitle(): string
    {
        return $this->metaTitulo ?: $this->titulo;
    }

    public function getSeoDescription(): string
    {
        return $this->metaDescripcion ?: ($this->extracto ?: $this->titulo);
    }

    public function __toString(): string
    {
        return $this->titulo;
    }
}
