<?php

namespace App\Entity;

use App\Repository\TaxonomiaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TaxonomiaRepository::class)]
#[ORM\Table(name: 'taxonomias')]
#[UniqueEntity(fields: ['slug'], message: 'Ya existe una taxonomía con este slug.')]
class Taxonomia
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'El nombre de la taxonomía es obligatorio.')]
    private string $nombre = '';

    #[ORM\Column(length: 120, unique: true)]
    #[Assert\Regex(pattern: '/^[a-z0-9-]*$/', message: 'El slug solo puede contener letras minúsculas, números y guiones.')]
    private string $slug = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descripcion = null;

    #[ORM\Column]
    private bool $jerarquica = false;

    #[ORM\Column]
    private bool $aplicaABlog = true;

    #[ORM\Column]
    private bool $aplicaAGaleria = true;

    #[ORM\Column]
    private bool $aplicaAContenidos = true;

    #[ORM\Column]
    private int $orden = 10;

    #[ORM\Column]
    private bool $activa = true;

    /**
     * @var Collection<int, TerminoTaxonomia>
     */
    #[ORM\OneToMany(targetEntity: TerminoTaxonomia::class, mappedBy: 'taxonomia', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['orden' => 'ASC', 'nombre' => 'ASC'])]
    private Collection $terminos;

    public function __construct()
    {
        $this->terminos = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $v): static { $this->nombre = trim($v); return $this; }
    public function getSlug(): string { return $this->slug; }
    public function setSlug(?string $v): static { $this->slug = strtolower(trim((string) $v, " \t\n\r\0\x0B/")); return $this; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function setDescripcion(?string $v): static { $this->descripcion = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function isJerarquica(): bool { return $this->jerarquica; }
    public function setJerarquica(bool $v): static { $this->jerarquica = $v; return $this; }
    public function isAplicaABlog(): bool { return $this->aplicaABlog; }
    public function setAplicaABlog(bool $v): static { $this->aplicaABlog = $v; return $this; }
    public function isAplicaAGaleria(): bool { return $this->aplicaAGaleria; }
    public function setAplicaAGaleria(bool $v): static { $this->aplicaAGaleria = $v; return $this; }
    public function isAplicaAContenidos(): bool { return $this->aplicaAContenidos; }
    public function setAplicaAContenidos(bool $v): static { $this->aplicaAContenidos = $v; return $this; }
    public function getOrden(): int { return $this->orden; }
    public function setOrden(int $v): static { $this->orden = $v; return $this; }
    public function isActiva(): bool { return $this->activa; }
    public function setActiva(bool $v): static { $this->activa = $v; return $this; }

    /**
     * @return Collection<int, TerminoTaxonomia>
     */
    public function getTerminos(): Collection { return $this->terminos; }

    public function getCantidadTerminosActivos(): int
    {
        $count = 0;
        foreach ($this->terminos as $t) {
            if ($t->isActivo()) {
                ++$count;
            }
        }

        return $count;
    }

    public function __toString(): string
    {
        return $this->nombre;
    }
}
