<?php

class Tarea{
    public array $tareas;

    public function __construct(){
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if(!isset($_SESSION["Tareas"])){
            $_SESSION["Tareas"] = [];
            $this->tareas = $_SESSION["Tareas"];
        } else {
            $this->tareas = $_SESSION["Tareas"];
        }
    }

    public function redireccionar(){
        header("Location: index.php");
        exit();
    }

    public function crearTarea($titulo, $prioridad){
        if (empty($_SESSION["Tareas"])) {
            $newId = 1;
        }else {
            $ultimoItem = end($_SESSION["Tareas"]);
            $newId = $ultimoItem["id"] + 1;
        }
        array_push($_SESSION["Tareas"], ["id" => $newId,"titulo" => $titulo, "prioridad" => $prioridad, "done" => false]);
        $this->redireccionar();
    }

    public function eliminarTarea($id){
        for ($i = 0; $i <= count($_SESSION["Tareas"]) ; $i++) {
            if ($_SESSION["Tareas"][$i]["id"] == $id) {
                unset($_SESSION["Tareas"][$i]);
            }
        }
        $this->redireccionar();
    }

    public function cambiarDone($id){
        for ($i = 0; $i <= count($_SESSION["Tareas"]) ; $i++) {
            if ($_SESSION["Tareas"][$i]["id"] == $id) {
                if ($_SESSION["Tareas"][$i]["done"] == true) {
                    $_SESSION["Tareas"][$i]["done"] = false;
                } else {
                    $_SESSION["Tareas"][$i]["done"] = true;
                }
            }
        }
        $this->redireccionar();
    }

    public function editarPrioridad($id, $prioridad){
        for ($i = 0; $i <= count($_SESSION["Tareas"]) ; $i++) {
            if ($_SESSION["Tareas"][$i]["id"] == $id) {
                $_SESSION["Tareas"][$i]["prioridad"] = $prioridad;
            }
        }
        $this->redireccionar();
    }

    public function mostrarContador() {
        $contadorPendientes = 0;
        $contadorCompletadas= 0;

        foreach ($_SESSION["Tareas"] as $tarea) {
            if ($tarea["done"] == false) {
                $contadorPendientes += 1;
            } else {
                $contadorCompletadas += 1;
            }
        }
        $_SESSION["mensaje"] = "Tareas pendientes | " . $contadorPendientes . "<br>" . "Tareas completadas | " . $contadorCompletadas;
        return $_SESSION["mensaje"];
    }
}