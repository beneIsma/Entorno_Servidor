<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $idProducto = $_POST["sku"];
    for ($i = 0; $i < count($_SESSION["inventario"]); $i++) {
        if ($idProducto === $_SESSION["inventario"][$i]["sku"] ) {
            unset($_SESSION["inventario"][$i]);
        }
    }
    $_SESSION["inventario"] = array_values($_SESSION["inventario"]);
    header('Location: ./index.php');
    exit();
}
header('Location: ./index.php');
exit();
?>
