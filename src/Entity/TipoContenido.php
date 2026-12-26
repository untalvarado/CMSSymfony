<?php

namespace App\Entity;

use App\Repository\TipoContenidoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: TipoContenidoRepository::class)]
#[ORM\Table(name: 'tipos_contenido')]
#[UniqueEntity(fields: ['slug'], message: 'Ya existe un tipo de contenido con esta ruta base (slug).')]
class TipoContenido
{
    public const LAYOUT_EDITORIAL = 'editorial';
    public const LAYOUT_TARJETAS = 'tarjetas';
    public const LAYOUT_GALERIA = 'galeria';
    public const LAYOUT_LISTA = 'lista';

    public const LAYOUTS = [
        'Editorial / Artículos' => self::LAYOUT_EDITORIAL,
        'Cuadrícula de Tarjetas / Portafolio' => self::LAYOUT_TARJETAS,
        'Galería Visual' => self::LAYOUT_GALERIA,
        'Lista / Directorio / Recursos' => self::LAYOUT_LISTA,
    ];

    public const SCHEMAS = [
        'Artículo (Article)' => 'Article',
        'Obra / Proyecto (CreativeWork)' => 'CreativeWork',
        'Evento (Event)' => 'Event',
        'Colección (CollectionPage)' => 'CollectionPage',
    ];

    public const ICONOS = [
        'Capas / Colección' => 'fa fa-layer-group',
        'Carpeta / Portafolio' => 'fa fa-briefcase',
        'Calendario / Eventos' => 'fa fa-calendar-days',
        'Micrófono / Podcast' => 'fa fa-microphone',
        'Libro / Recursos' => 'fa fa-book',
        'Estrella / Destacados' => 'fa fa-star',
        'Cámara / Multimedia' => 'fa fa-photo-film',
        'Mapa / Lugares' => 'fa fa-map-location-dot',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'El nombre plural del tipo de contenido es obligatorio.')]
    private string $nombre = '';

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'El nombre singular es obligatorio.')]
    private string $nombreSingular = '';

    #[ORM\Column(length: 120, unique: true)]
    #[Assert\Regex(pattern: '/^[a-z0-9-]*$/', message: 'La ruta base solo puede contener letras minúsculas, números y guiones (sin barras).')]
    private string $slug = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descripcion = null;

    #[ORM\Column(length: 60)]
    private string $icono = 'fa fa-layer-group';

    #[ORM\Column(length: 30)]
    private string $layout = self::LAYOUT_TARJETAS;

    #[ORM\Column(length: 40)]
    private string $schemaTipo = 'CreativeWork';

    #[ORM\Column]
    private bool $usaPortada = true;

    #[ORM\Column]
    private bool $usaFecha = true;

    #[ORM\Column]
    private bool $usaEnlaceExterno = false;

    #[ORM\Column]
    private bool $usaResumenGeo = false;

    #[ORM\Column]
    private bool $usaAtributosExtra = true;

    #[ORM\Column]
    private bool $mostrarEnMenuAdmin = true;

    #[ORM\Column]
    private int $orden = 10;

    #[ORM\Column]
    private bool $activo = true;

    #[ORM\Column]
    private \DateTimeImmutable $creadoEn;

    #[ORM\Column]
    private \DateTimeImmutable $actualizadoEn;

    /**
     * @var Collection<int, EntradaContenido>
     */
    #[ORM\OneToMany(targetEntity: EntradaContenido::class, mappedBy: 'tipoContenido', cascade: ['remove'], orphanRemoval: true)]
    private Collection $entradas;

    public function __construct()
    {
        $now = new \DateTimeImmutable();
        $this->creadoEn = $now;
        $this->actualizadoEn = $now;
        $this->entradas = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $v): static { $this->nombre = trim($v); return $this; }
    public function getNombreSingular(): string { return $this->nombreSingular; }
    public function setNombreSingular(string $v): static { $this->nombreSingular = trim($v); return $this; }
    public function getSlug(): string { return $this->slug; }
    public function setSlug(?string $v): static { $this->slug = strtolower(trim((string) $v, " \t\n\r\0\x0B/")); return $this; }
    public function getRutaPublica(): string { return '/' . ltrim($this->slug, '/'); }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function setDescripcion(?string $v): static { $this->descripcion = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function getIcono(): string { return $this->icono; }
    public function setIcono(string $v): static { $this->icono = trim($v) ?: 'fa fa-layer-group'; return $this; }
    public function getLayout(): string { return $this->layout; }
    public function setLayout(string $v): static { $this->layout = $v; return $this; }
    public function getSchemaTipo(): string { return $this->schemaTipo; }
    public function setSchemaTipo(string $v): static { $this->schemaTipo = $v; return $this; }
    public function isUsaPortada(): bool { return $this->usaPortada; }
    public function setUsaPortada(bool $v): static { $this->usaPortada = $v; return $this; }
    public function isUsaFecha(): bool { return $this->usaFecha; }
    public function setUsaFecha(bool $v): static { $this->usaFecha = $v; return $this; }
    public function isUsaEnlaceExterno(): bool { return $this->usaEnlaceExterno; }
    public function setUsaEnlaceExterno(bool $v): static { $this->usaEnlaceExterno = $v; return $this; }
    public function isUsaResumenGeo(): bool { return $this->usaResumenGeo; }
    public function setUsaResumenGeo(bool $v): static { $this->usaResumenGeo = $v; return $this; }
    public function isUsaAtributosExtra(): bool { return $this->usaAtributosExtra; }
    public function setUsaAtributosExtra(bool $v): static { $this->usaAtributosExtra = $v; return $this; }
    public function isMostrarEnMenuAdmin(): bool { return $this->mostrarEnMenuAdmin; }
    public function setMostrarEnMenuAdmin(bool $v): static { $this->mostrarEnMenuAdmin = $v; return $this; }
    public function getOrden(): int { return $this->orden; }
    public function setOrden(int $v): static { $this->orden = $v; return $this; }
    public function isActivo(): bool { return $this->activo; }
    public function setActivo(bool $v): static { $this->activo = $v; return $this; }
    public function getCreadoEn(): \DateTimeImmutable { return $this->creadoEn; }
    public function getActualizadoEn(): \DateTimeImmutable { return $this->actualizadoEn; }
    public function setActualizadoEn(\DateTimeImmutable $v): static { $this->actualizadoEn = $v; return $this; }

    /**
     * @return Collection<int, EntradaContenido>
     */
    public function getEntradas(): Collection { return $this->entradas; }

    public function getCantidadEntradasPublicadas(): int
    {
        $count = 0;
        foreach ($this->entradas as $e) {
            if ($e->isPublicado()) {
                ++$count;
            }
        }

        return $count;
    }

    #[Assert\Callback]
    public function validarRutaReservada(ExecutionContextInterface $context): void
    {
        if ($this->slug === '') {
            return;
        }

        $reservadas = [...Pagina::RUTAS_RESERVADAS, 'taxonomia'];
        if (in_array($this->slug, $reservadas, true)) {
            $context->buildViolation('La ruta "/{{ ruta }}" está reservada por el sistema. Usa otra ruta base.')
                ->setParameter('{{ ruta }}', $this->slug)
                ->atPath('slug')
                ->addViolation();
        }
    }

    public function __toString(): string
    {
        return sprintf('%s (/%s)', $this->nombre, $this->slug);
    }
}
