<?php

class Libro{

    public string $titulo,$autor,$paginas;

    public function __construct(string $titulo, string $autor, string $paginas){
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->paginas = $paginas;
    }

    public function calculateTotalPages(array $library) {
        $totalPag = 0;
        for ($i = 0; $i < count($library); $i++) {
            $totalPag += $library[$i]->paginas;
        }
        return $totalPag;
    }

}