<?php

namespace App\Entity;

use App\Repository\PaginaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: PaginaRepository::class)]
#[ORM\Table(name: 'paginas')]
#[UniqueEntity(fields: ['slug'], message: 'Ya existe una página con esta URL (ruta).')]
class Pagina
{
    public const RUTAS_RESERVADAS = [
        'admin',
        'blog',
        'galeria',
        'taxonomia',
        'nosotros',
        'contacto',
        'ingresar',
        'salir',
        'assets',
        'uploads',
        'bundles',
        'sitemap.xml',
        'robots.txt',
        'llms.txt',
        '_error',
        '_profiler',
        '_wdt',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 160)]
    #[Assert\NotBlank(message: 'El título de la página es obligatorio.')]
    private string $titulo = '';

    #[ORM\Column(length: 140, unique: true)]
    #[Assert\Regex(
        pattern: '/^(?:[a-z0-9-]+(?:\/[a-z0-9-]+)*)?$/',
        message: 'La ruta solo puede contener letras minúsculas, números, guiones y barras "/" (ej. "podcast" o "servicios/consultoria").'
    )]
    private string $slug = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $subtitulo = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $contenido = null;

    #[ORM\Column(length: 160, nullable: true)]
    private ?string $metaTitulo = null;

    #[ORM\Column(length: 320, nullable: true)]
    private ?string $metaDescripcion = null;

    #[ORM\Column]
    private bool $mostrarCabecera = true;

    #[ORM\Column]
    private bool $publicada = true;

    #[ORM\Column]
    private \DateTimeImmutable $creadaEn;

    #[ORM\Column]
    private \DateTimeImmutable $actualizadaEn;

    public function __construct()
    {
        $now = new \DateTimeImmutable();
        $this->creadaEn = $now;
        $this->actualizadaEn = $now;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitulo(): string { return $this->titulo; }
    public function setTitulo(string $v): static { $this->titulo = trim($v); return $this; }
    public function getSlug(): string { return $this->slug; }
    public function setSlug(?string $v): static
    {
        $normalizado = strtolower(trim((string) $v));
        $normalizado = str_replace('\\', '/', $normalizado);
        $normalizado = preg_replace('#/+#', '/', $normalizado) ?? $normalizado;
        $this->slug = trim($normalizado, '/');

        return $this;
    }

    public function getRutaPublica(): string
    {
        return '/' . ltrim($this->slug, '/');
    }

    #[Assert\Callback]
    public function validarRutaReservada(ExecutionContextInterface $context): void
    {
        if ($this->slug === '') {
            return;
        }

        $primerSegmento = explode('/', $this->slug)[0];
        if (in_array($this->slug, self::RUTAS_RESERVADAS, true) || in_array($primerSegmento, self::RUTAS_RESERVADAS, true)) {
            $context->buildViolation('La ruta "/{{ ruta }}" está reservada por el sistema. Usa otra ruta.')
                ->setParameter('{{ ruta }}', $this->slug)
                ->atPath('slug')
                ->addViolation();
        }
    }
    public function getSubtitulo(): ?string { return $this->subtitulo; }
    public function setSubtitulo(?string $v): static { $this->subtitulo = $v; return $this; }
    public function getContenido(): ?string { return $this->contenido; }
    public function setContenido(?string $v): static { $this->contenido = $v; return $this; }
    public function getMetaTitulo(): ?string { return $this->metaTitulo; }
    public function setMetaTitulo(?string $v): static { $this->metaTitulo = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function getMetaDescripcion(): ?string { return $this->metaDescripcion; }
    public function setMetaDescripcion(?string $v): static { $this->metaDescripcion = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function isMostrarCabecera(): bool { return $this->mostrarCabecera; }
    public function setMostrarCabecera(bool $v): static { $this->mostrarCabecera = $v; return $this; }
    public function isPublicada(): bool { return $this->publicada; }
    public function setPublicada(bool $v): static { $this->publicada = $v; return $this; }
    public function getCreadaEn(): \DateTimeImmutable { return $this->creadaEn; }
    public function getActualizadaEn(): \DateTimeImmutable { return $this->actualizadaEn; }
    public function setActualizadaEn(\DateTimeImmutable $v): static { $this->actualizadaEn = $v; return $this; }

    public function getSeoTitle(): string
    {
        return $this->metaTitulo ?: $this->titulo;
    }

    public function getSeoDescription(): string
    {
        return $this->metaDescripcion ?: ($this->subtitulo ?: $this->titulo);
    }

    public function __toString(): string
    {
        return sprintf('%s (/%s)', $this->titulo, $this->slug);
    }
}
