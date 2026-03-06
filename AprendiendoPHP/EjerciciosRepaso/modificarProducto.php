<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idProducto = $_POST["sku"];
    $precioModificado = $_POST["precioModificado"];
    for ($i = 0; $i < count($_SESSION["inventario"]); $i++) {
        if ($_SESSION["inventario"][$i]["sku"] == $idProducto) {
            $_SESSION["inventario"][$i]["price"] = $precioModificado;
        }
    }
    header('Location: ./index.php');
    exit();
}
header('Location: ./index.php');
exit();
?>
