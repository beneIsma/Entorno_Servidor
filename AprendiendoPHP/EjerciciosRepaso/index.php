<?php
session_start();
if (!isset($_SESSION["inventario"])) {
    $_SESSION["inventario"] = [];
}

?>


<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos</title>
</head>
<body>
    <?php
        include_once "misProductos.php";
        ?>
    <h1>Agregar producto</h1>
    <form method="post" action="agregarProducto.php">
        <input type="text" name="id" placeholder="id" required>
        <input type="text" name="nombre" placeholder="nombre" required>
        <input type="text" name="precio" placeholder="precio" required>
        <input type="text" name="stock" placeholder="stock" required>
    <button type="submit">Enviar</button>
</form>
    <?php
        if (isset($_SESSION["error"])) {
            echo $_SESSION["error"];
        }
    ?>
</body>
</html>
