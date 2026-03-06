<?php

class Persona {
    private String $id;
    private String $nombre;
    private int $edad;
    private String $ciudad;

    public function __construct(String $id, string $nombre, int $edad, string $ciudad)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->ciudad = $ciudad;
        $this->productos = ["Producto 1", "Producto 2", "Producto 3"];
    }


    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param mixed $id
     */
    public function setId($id): void
    {
        $this->id = $id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function setEdad(int $edad): void
    {
        $this->edad = $edad;
    }

    public function getCiudad(): string
    {
        return $this->ciudad;
    }

    public function setCiudad(string $ciudad): void
    {
        $this->ciudad = $ciudad;
    }

    function ordenarProductos(){
        foreach ($this->productos as $producto){
            echo $producto . "<br>";
        }
    }

}