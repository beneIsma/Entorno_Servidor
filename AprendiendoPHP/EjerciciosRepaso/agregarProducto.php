<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];
    for ($i = 0; $i < count($_SESSION["inventario"]); $i++) {
        if ($id === $_SESSION["inventario"][$i]["sku"]) {
            $_SESSION["error"] = "Este id ya esta asignado a un producto";
            header("location: ./index.php");
            exit();
        }
    }
    if ($precio > 0 && $stock >= 0) {
        array_push($_SESSION["inventario"], ["sku" => $id, "name" => $nombre, "price" => $precio, "stock" => $stock]);
    }else if ($precio < 0) {
        $_SESSION["error"] = "El precio no puede ser menor que 0";
        header('Location: ./index.php');
        exit();
    }else if ($stock < 0) {
        $_SESSION["error"] = "El stock no puede ser menor que 0";
        header('Location: ./index.php');
        exit();
    }
    header('Location: ./index.php');
    exit();
}
header('Location: ./index.php');
exit();
?>
