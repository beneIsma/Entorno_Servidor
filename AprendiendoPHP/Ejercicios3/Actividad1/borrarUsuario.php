<?php
session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nombre = $_POST["indice"];
        for ($i = 0; $i <= count($_SESSION["arrayUsuario"]); $i++) {
            if ($_SESSION["arrayUsuario"][$i]["nombre"] == $nombre) {
                unset($_SESSION["arrayUsuario"][$i]);
            }
        }
        $_SESSION["arrayUsuario"] = array_values($_SESSION["arrayUsuario"]);
        header("Location: ./index.php");
        exit();
    }
    header("Location: ./index.php");
    exit();

?>
