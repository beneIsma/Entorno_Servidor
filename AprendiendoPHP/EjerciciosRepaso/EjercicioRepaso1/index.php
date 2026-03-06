<?php
require_once "Inventario.php";
    $inventario = new Inventario();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if ($_POST["tipo"] === "agregarUnProducto") {
            $nombre = $_POST["nombre"];
            $precio = $_POST["precio"];
            $stock = $_POST["stock"];
            $inventario->agregarProducto($nombre, $precio, $stock);
        }
        if ($_POST["tipo"] === "eliminarProducto") {
            $id = $_POST["id"];
            $inventario->eliminarProducto($id);
        }
        if ($_POST["tipo"] === "modificarProducto") {
            $id = $_POST["id"];
            $nuevoPrecio = $_POST["nuevoPrecio"];
            $inventario->modificarPrecio($id,$nuevoPrecio);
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
    <form method="post">
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="number" min="1" name="precio" placeholder="Precio">
        <input type="number" min="1" name="stock" placeholder="Stock">
        <input type="hidden" name="tipo" value="agregarUnProducto">
        <button type="submit">Agregar producto</button>
    </form>

    <?php
    if (empty($_SESSION["inventario"])) {
        echo "<p>No hay productos en el array</p>";
    }else {
        $inventario->mostrarHTML();
        $inventario->mostrarInfo();
    }
    echo "<p>Tu pagina se recargo " . $_SESSION["contador"] . " veces</p>"?>
</body>
</html>
