<?php

class Usuario
{

    private string $nombre, $apellido, $email, $curso;
    private bool $activo;

    public function __construct($nombre, $apellido, $email, $curso){
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->curso = $curso;
        $this->activo = false;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getApellido(): string
    {
        return $this->apellido;
    }

    public function setApellido(string $apellido): void
    {
        $this->apellido = $apellido;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getCurso(): string
    {
        return $this->curso;
    }

    public function setCurso(string $curso): void
    {
        $this->curso = $curso;
    }

    public function isActivo(): bool
    {
        return $this->activo;
    }

    public function setActivo(bool $activo): void
    {
        $this->activo = $activo;
    }

    public function cambiarActividad(){
        if (!$this->activo) {
            $this->activo = true;
        }
    }

}