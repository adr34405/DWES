<?php

class Libro {
    private $titulo;
    private $autor;
    private $anioPublicacion;
    private $genero;
    private $isbn;

    public function __construct($titulo, $autor, $anioPublicacion, $genero, $isbn) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anioPublicacion = $anioPublicacion;
        $this->genero = $genero;
        $this->isbn = $isbn;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function getAnioPublicacion() {
        return $this->anioPublicacion;
    }

    public function getGenero() {
        return $this->genero;
    }

    public function getIsbn() {
        return $this->isbn;
    }
}
?>