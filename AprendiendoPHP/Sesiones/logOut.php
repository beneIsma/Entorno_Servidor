<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    //Borra una variable de la sesion
    unset($_SESSION["usuario"]);
    // Borra todos los datos de la sesion session_unset();
    header("location: ./index.php");
}else {
    header("location: ./panelControl.php");
    exit();
}
