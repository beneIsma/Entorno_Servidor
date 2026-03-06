<?php

class User{

    public String $id, $name, $surname, $email, $course;
    public bool $active;

    function __construct($id, $name, $surname, $email, $course, $active){
        $this->id = $id;
        $this->name = $name;
        $this->surname = $surname;
        $this->email = $email;
        $this->course = $course;
        $this->active = $active;
    }

    public function agregarUsuario($usuario){
        array_push($_SESSION["students"], $usuario);
        $this->redireccionarPagina();

    }
    public function redireccionarPagina(){
        header('Location: ./index.php');
        exit();

    }
    public function fullName(){
        return $this->name ." ". $this->surname;
    }

    public function toggleActivity(){
        if ($this->active == true){
            $this->active = false;
        }else {
            $this->active = true;
        }
    }


    public function updateEmail(string $email): bool{
        $_SESSION['mensaje'] = "El email no es valido";
        $resultado = filter_var($email, FILTER_VALIDATE_EMAIL);
        if ($resultado){
            $this->email = $email;
            $_SESSION['mensaje'] = "Email cambiado";
            $this->redireccionarPagina();
        }else{
            $this->redireccionarPagina();
        }
        return $_SESSION['mensaje'];
    }
}