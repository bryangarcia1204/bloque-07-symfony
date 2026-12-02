<?php

namespace App\Entity;

use App\Repository\LibroRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: LibroRepository::class)]
#[ORM\Table(name: 'libros')]
class Libro
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'El título es obligatorio.')]
    #[Assert\Length(max: 150, maxMessage: 'El título no puede pasar de {{ limit }} caracteres.')]
    private ?string $titulo = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'El autor es obligatorio.')]
    #[Assert\Length(max: 100, maxMessage: 'El autor no puede pasar de {{ limit }} caracteres.')]
    private ?string $autor = null;

    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotNull(message: 'El año es obligatorio.')]
    #[Assert\GreaterThanOrEqual(1400, message: 'El año debe ser 1400 o posterior.')]
    private ?int $anio = null;

    #[ORM\Column(length: 40)]
    #[Assert\NotBlank(message: 'El género es obligatorio.')]
    #[Assert\Length(max: 40, maxMessage: 'El género no puede pasar de {{ limit }} caracteres.')]
    private ?string $genero = null;

    #[ORM\Column(options: ['default' => 1])]
    #[Assert\NotNull(message: 'El número de ejemplares es obligatorio.')]
    #[Assert\PositiveOrZero(message: 'Los ejemplares deben ser 0 o más.')]
    private ?int $ejemplares = 1;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(?string $titulo): static
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getAutor(): ?string
    {
        return $this->autor;
    }

    public function setAutor(?string $autor): static
    {
        $this->autor = $autor;

        return $this;
    }

    public function getAnio(): ?int
    {
        return $this->anio;
    }

    public function setAnio(?int $anio): static
    {
        $this->anio = $anio;

        return $this;
    }

    public function getGenero(): ?string
    {
        return $this->genero;
    }

    public function setGenero(?string $genero): static
    {
        $this->genero = $genero;

        return $this;
    }

    public function getEjemplares(): ?int
    {
        return $this->ejemplares;
    }

    public function setEjemplares(?int $ejemplares): static
    {
        $this->ejemplares = $ejemplares;

        return $this;
    }

    #[Assert\Callback]
    public function validarAnio(ExecutionContextInterface $contexto): void
    {
        if ($this->anio !== null && $this->anio > (int) date('Y')) {
            $contexto->buildViolation('El año no puede ser posterior al año actual.')
                ->atPath('anio')
                ->addViolation();
        }
    }
}
