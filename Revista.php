<?php
require_once __DIR__ . '/IPublicable.php';
require_once __DIR__ . '/Autor.php';

// Revista también implementa IPublicable (tras el refactor indicado en la guía)
class Revista implements IPublicable {
    private string $titulo;
    private Autor $autor;         // editor/a responsable
    private int $numeroEdicion;

    public function __construct(string $titulo, Autor $autor, int $numeroEdicion) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->numeroEdicion = $numeroEdicion;
    }

    public function getTitulo(): string { return $this->titulo; }
    public function getAutor(): Autor { return $this->autor; }
    public function getNumeroEdicion(): int { return $this->numeroEdicion; }

    public function setTitulo(string $titulo): void { $this->titulo = $titulo; }
    public function setAutor(Autor $autor): void { $this->autor = $autor; }
    public function setNumeroEdicion(int $numero): void { $this->numeroEdicion = $numero; }

    // Sobrescribe el formato de impresión
    public function getInfo(): string {
        return "Revista: {$this->titulo} — Edición #{$this->numeroEdicion} — Editor/a: " . $this->autor->getNombreCompleto();
    }
}
