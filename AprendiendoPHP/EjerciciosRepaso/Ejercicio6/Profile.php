<?php

class Profile{

    public array $profile;
    public function __construct(){
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION["profile"])) {
            $_SESSION["profile"] = [];
            $this->profile = $_SESSION["profile"];
        } else {
            $this->profile = $_SESSION["profile"];
        }
    }

    public function redireccionar(){
        header("Location: index.php");
        exit();
    }
    public function logear($firstName, $email){
        array_push($_SESSION["profile"], ["Usuario" => $firstName, "Email" => $email]);
        $this->redireccionar();
    }

    public function logout(){
        unset($_SESSION["profile"]);
    }

    public function editarNombre($profile, $newName){
        $_SESSION["mensajeNombre"] = "";
        for ($i = 0; $i < count($_SESSION["profile"]); $i++) {
            if ($_SESSION["profile"][$i]["Usuario"] == $profile) {
                $_SESSION["profile"][$i]["Usuario"] = $newName;
                $_SESSION["mensajeNombre"] = "Nombre de usuario actualizado";

            }
        }
    }

    public function editarEmail($profile, $newEmail){
        $emailValido = filter_var($newEmail, FILTER_VALIDATE_EMAIL);
        $_SESSION["mensajeEmail"] = "";
        for ($i = 0; $i < count($_SESSION["profile"]); $i++) {
            if ($_SESSION["profile"][$i]["Usuario"] == $profile) {
                if ($emailValido) {
                    $_SESSION["profile"][$i]["Email"] = $newEmail;
                    $_SESSION["mensajeEmail"] ="Email cambiado correctamente";
                } else {
                    $_SESSION["mensajeEmail"] ="Email no válido";
                }
            }
        }
        return $_SESSION["mensajeEmail"];
    }

}