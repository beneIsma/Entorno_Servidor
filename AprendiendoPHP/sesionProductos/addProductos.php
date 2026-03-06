<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"];
    $categoria = $_POST["Categoria"];
    array_push($_SESSION["productos"],[
        "nombre"=>$nombre,
        "precio"=>$precio,
        "categoria"=>$categoria
    ]);
    header("Location: ./index.php");
    exit();

    }else {
        header("Location: ./index.php");
        exit();
}


?>