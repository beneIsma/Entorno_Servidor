<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once "Inventario.php";
$inventario = new Inventario();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["tipo"] == "addProducto") {
        $sku = $_POST["sku"];
        $nombre = $_POST["nombre"];
        $precio = $_POST["precio"];
        $stock = $_POST["stock"];
        $inventario->añadirProducto($sku, $nombre, $precio, $stock);
    }
    if ($_POST["tipo"] == "eliminarUnProducto") {
        $sku = $_POST["sku"];
        $inventario->eliminarUnProducto($sku);
    }
    if ($_POST["tipo"] == "modificarUnProducto") {
        $precio = $_POST["precio"];
        $sku = $_POST["sku"];
        $inventario->modificarPrecio($sku, $precio);
    }
    if ($_POST["tipo"] == "vaciarInventario") {
        $inventario->vaciarInventario();
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventario</title>
</head>
<body>
    <h1>Agregar producto</h1><hr><br>
    <form method="post">
        <input type="text" name="sku" placeholder="Introduce el id" required>
        <input type="text" name="nombre" placeholder="Nombre del producto" required>
        <input type="text" name="precio" placeholder="Precio del producto" required>
        <input type="text" name="stock" placeholder="Stock del producto" required>
        <input type="hidden" name="tipo" value="addProducto">
        <button type="submit">Agregar producto</button><br>
        <?php
        if (isset($_SESSION["error"])) {
            echo $_SESSION["error"];
        }
        ?>
    </form><br>

    <?php $inventario->mostrarHTML() ?>
    <?php $inventario->mostrarInformeInventario() ?>
</body>
</html>
