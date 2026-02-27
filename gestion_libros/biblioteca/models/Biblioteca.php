<?php

class Biblioteca {

    private $libros = [];

    public function agregarLibro(Libro $libro) {
        $this->libros[] = $libro;
    }

    public function buscarPorTitulo($titulo) {
        $resultado = [];

        foreach ($this->libros as $libro) {
            if (stripos($libro->getTitulo(), $titulo) !== false) {
                $resultado[] = $libro;
            }
        }

        return $resultado;
    }

    public function prestarLibro($id) {
        foreach ($this->libros as $libro) {
            if ($libro->getId() == $id) {
                return $libro->prestar();
            }
        }
        return false;
    }

    public function mostrarLibros() {
        return $this->libros;
    }
}