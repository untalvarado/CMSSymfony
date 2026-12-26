<?php

namespace App\Entity;

use App\Repository\ArchivoMedioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ArchivoMedioRepository::class)]
#[ORM\Table(name: 'archivos_medios')]
class ArchivoMedio
{
    public const CARPETAS = [
        'General' => 'general',
        'Identidad y Marca' => 'identidad',
        'Blog' => 'blog',
        'Bloques y Páginas' => 'bloques',
        'Tipos de Contenido' => 'contenidos',
        'Documentos / PDF' => 'documentos',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 160)]
    #[Assert\NotBlank(message: 'El título del archivo es obligatorio.')]
    private string $titulo = '';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $archivo = null;

    #[ORM\Column(length: 220, nullable: true)]
    private ?string $textoAlt = null;

    #[ORM\Column(length: 60)]
    private string $carpeta = 'general';

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $mimeType = null;

    #[ORM\Column(nullable: true)]
    private ?int $tamanoBytes = null;

    #[ORM\Column(nullable: true)]
    private ?int $anchoPx = null;

    #[ORM\Column(nullable: true)]
    private ?int $altoPx = null;

    #[ORM\Column]
    private \DateTimeImmutable $creadoEn;

    #[ORM\Column]
    private \DateTimeImmutable $actualizadoEn;

    /**
     * @var Collection<int, TerminoTaxonomia>
     */
    #[ORM\ManyToMany(targetEntity: TerminoTaxonomia::class)]
    #[ORM\JoinTable(name: 'archivos_medios_terminos')]
    private Collection $terminos;

    public function __construct()
    {
        $now = new \DateTimeImmutable();
        $this->creadoEn = $now;
        $this->actualizadoEn = $now;
        $this->terminos = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getTitulo(): string { return $this->titulo; }
    public function setTitulo(string $v): static { $this->titulo = trim($v); return $this; }
    public function getArchivo(): ?string { return $this->archivo; }
    public function setArchivo(?string $v): static { $this->archivo = $v; return $this; }
    public function getTextoAlt(): ?string { return $this->textoAlt; }
    public function setTextoAlt(?string $v): static { $this->textoAlt = $v !== null && trim($v) !== '' ? trim($v) : null; return $this; }
    public function getCarpeta(): string { return $this->carpeta; }
    public function setCarpeta(string $v): static { $this->carpeta = $v ?: 'general'; return $this; }
    public function getMimeType(): ?string { return $this->mimeType; }
    public function setMimeType(?string $v): static { $this->mimeType = $v; return $this; }
    public function getTamanoBytes(): ?int { return $this->tamanoBytes; }
    public function setTamanoBytes(?int $v): static { $this->tamanoBytes = $v; return $this; }
    public function getAnchoPx(): ?int { return $this->anchoPx; }
    public function setAnchoPx(?int $v): static { $this->anchoPx = $v; return $this; }
    public function getAltoPx(): ?int { return $this->altoPx; }
    public function setAltoPx(?int $v): static { $this->altoPx = $v; return $this; }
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

    public function getArchivoPublicPath(): ?string
    {
        return $this->archivo ? 'uploads/medios/' . ltrim($this->archivo, '/') : null;
    }

    public function getRutaPublica(): ?string
    {
        $path = $this->getArchivoPublicPath();

        return $path !== null ? '/' . ltrim($path, '/') : null;
    }

    public function isImagen(): bool
    {
        if ($this->mimeType !== null && str_starts_with($this->mimeType, 'image/')) {
            return true;
        }

        $ext = strtolower((string) pathinfo((string) $this->archivo, PATHINFO_EXTENSION));

        return in_array($ext, ['webp', 'jpg', 'jpeg', 'png', 'gif', 'svg', 'avif'], true);
    }

    public function getTamanoLegible(): string
    {
        if ($this->tamanoBytes === null || $this->tamanoBytes <= 0) {
            return '—';
        }

        if ($this->tamanoBytes >= 1048576) {
            return sprintf('%.2f MB', $this->tamanoBytes / 1048576);
        }

        return sprintf('%.1f KB', max(0.1, $this->tamanoBytes / 1024));
    }

    public function getDimensionesTexto(): string
    {
        if ($this->anchoPx !== null && $this->altoPx !== null && $this->anchoPx > 0 && $this->altoPx > 0) {
            return sprintf('%d × %d px', $this->anchoPx, $this->altoPx);
        }

        return $this->mimeType ?: '—';
    }

    public function __toString(): string
    {
        return sprintf('%s [%s]', $this->titulo, strtoupper($this->carpeta));
    }
}
