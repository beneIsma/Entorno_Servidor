<?php
/*
 * Vamos a tener 2 archivos.
 *  - index.php
 *  - addProductos.php
 *
 *  En index.php vamos a tener un html donde van a aparecer productos
 *  de un array. Este array lo guardaremos en sesión. $_SESSION['productos'] = [];
 *
 *  quiero que en mi index.php haya una sessión que me muestre todos los productos.
 *  Después de esta sección haya un formulario para añadir productos. Los campos serán: nombre, precio, categoría.
 *
 * Los productos dentro del array serán clave-valor con la estructura nombre, precio, categoría.
 *
 *  El formulario llamará al archivo addProducto.php y usará el método POST.
 *
 *  En el archivo addProducto.php lo que haremos será agregar al array el elemento que hemos introducido a través del formulario.
 *
 *  Luego, redirigiremos de nuevo al index.php donde, cuando retornemos deberá de aparecer los productos en la sección correspondiente.
 * */
session_start();
if (!isset($_SESSION["productos"])) {
    $_SESSION["productos"] = [];
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pagina de productos</title>
    <style>
        .item {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            gap: 35px;
            box-sizing: border-box;
            box-shadow: 0 2px 3px rgba(0,0,0,0.2);
            width: fit-content;
            margin: 0 auto 10px;
        }
    </style>
</head>
<body>
<?php
if (count($_SESSION["productos"]) == 0) {
    echo "<p>No hay productos</p>";
} else {
    foreach ($_SESSION["productos"] as $producto) {
        ?>
        <div class="item">
            <p>Nombre: <?php echo $producto["nombre"]; ?></p>
            <p>Precio: <?php echo $producto["precio"]; ?></p>
            <form method="post" action="eliminarProducto.php">
                <input type="hidden" value="<?php echo $producto['nombre']; ?>" name="nombre">
                <button type="submit">Borrar este</button>
            </form>
        </div>
        <?php
    }
}
?>
<form method="post" action="addProductos.php" style="margin: 40px auto 20px; width: 500px; display: flex; flex-flow: column nowrap; gap: 20px">
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="text" name="precio" placeholder="precio">
    <input type="text" name="categoria" placeholder="categoria">
    <button type="submit">Agregar</button>
</form>

<form method="post" action="borrarTodosProductos.php" style="width: 500px; margin: 80px auto 20px">
    <button style="width: 100%;" type="submit">Borrar todos los productos</button>
</form>

</body>
</html>