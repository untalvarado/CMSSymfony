<?php

namespace App\Entity;

use App\Repository\TerminoTaxonomiaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TerminoTaxonomiaRepository::class)]
#[ORM\Table(name: 'terminos_taxonomia')]
#[ORM\UniqueConstraint(name: 'UNIQ_TERMINO_TAXONOMIA_SLUG', columns: ['taxonomia_id', 'slug'])]
#[UniqueEntity(fields: ['taxonomia', 'slug'], message: 'Ya existe un término con este slug dentro de la misma taxonomía.')]
class TerminoTaxonomia
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'terminos')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Debes seleccionar una taxonomía.')]
    private ?Taxonomia $taxonomia = null;

    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?self $padre = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'El nombre del término es obligatorio.')]
    private string $nombre = '';

    #[ORM\Column(length: 140)]
    #[Assert\Regex(pattern: '/^[a-z0-9-]*$/', message: 'El slug solo puede contener letras minúsculas, números y guiones.')]
    private string $slug = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descripcion = null;

    #[ORM\Column]
    private int $orden = 10;

    #[ORM\Column]
    private bool $activo = true;

    public function getId(): ?int { return $this->id; }
    public function getTaxonomia(): ?Taxonomia { return $this->taxonomia; }
    public function setTaxonomia(?Taxonomia $v): static { $this->taxonomia = $v; return $this; }
    public function getPadre(): ?self { return $this->padre; }
    public function setPadre(?self $v): static { $this->padre = $v; return $this; }
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $v): static { $this->nombre = trim($v); return $this; }
    public function getSlug(): string { return $this->slug; }
    public function setSlug(?string $v): static { $this->slug = strtolower(trim((string) $v, " \t\n\r\0\x0B/")); return $this; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function setDescripcion(?string $v): static { $this->descripcion = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function getOrden(): int { return $this->orden; }
    public function setOrden(int $v): static { $this->orden = $v; return $this; }
    public function isActivo(): bool { return $this->activo; }
    public function setActivo(bool $v): static { $this->activo = $v; return $this; }

    public function __toString(): string
    {
        if ($this->taxonomia !== null) {
            return sprintf('%s: %s', $this->taxonomia->getNombre(), $this->nombre);
        }

        return $this->nombre;
    }
}
