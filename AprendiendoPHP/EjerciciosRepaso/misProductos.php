<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (count($_SESSION["inventario"]) === 0) {
    echo "<p>No hay productos disponibles</p>";
}else {
    foreach ($_SESSION["inventario"] as $producto) {
        echo "<strong>Id: </strong>" . $producto["sku"] . "<br>";
        echo "<strong>Nombre: </strong>" . $producto["name"] . "<br>";
        echo "<strong>Precio: </strong>" . $producto["price"] . "<br>";
        echo "<strong>Stock: </strong>" . $producto["stock"] . "<br>";
        ?>
        <form method="post" action="eliminarProducto.php">
            <input type="hidden" name="sku" value="<?php echo $producto["sku"]; ?>">
            <button type="submit">Eliminar producto</button>
        </form><br>
        <form method="post" action="modificarProducto.php">
            <input type="hidden" name="sku" value="<?php echo $producto["sku"]; ?>">
            <input type="number" name="precioModificado">
            <button type="submit">Modificar precio</button>
        </form>
        <?php
    }
}
?>
