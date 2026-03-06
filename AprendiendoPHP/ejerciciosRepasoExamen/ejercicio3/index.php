<?php
/*
 * Crea una variable de persistencia (session) llamada productos.
 *
 * Estos productos deben de aparecer en una sección de html.
 *
 * Crea un formulario para añadir productos ([{nombre, precio, cantidad}, ...]).
 *  - Los campos requeridos del formulario son:
 *      - nombre
 *      - precio
 *      - cantidad
 *
 * añadir un botón para eliminar el producto en cuestión.
 *
 * Añadir un formulario para modificar el precio de ese producto en cuestión.
 * */

require_once "Product.php";
$productos = new Product();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($_POST['tipo'] == "addProducto") {
        $nombre = $_POST["nombre"];
        $precio = $_POST["precio"];
        $cantidad = $_POST["cantidad"];
        $productos->addProducto($nombre, $precio, $cantidad);
    }
    if ($_POST['tipo'] == "deleteProducto") {
        $nombre = $_POST["p1"];
        $productos->deleteProducto($nombre);
    }
    if ($_POST['tipo'] == "editPrecioProducto") {
        $precio = $_POST["precio"];
        $nombre = $_POST["p1"]; 
        $productos->editProducto($precio, $nombre);
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio de repaso exámen 3</title>
</head>
<body>

<?php
    $productos->productosHTML();
?>

    <form method="post" style="margin-top: 100px">
        <input type="text" name="nombre" placeholder="Nombre producto">
        <input type="text" name="precio" placeholder="Precio producto">
        <input type="number" name="cantidad" placeholder="cantidad">
        <input type="hidden" name="tipo" value="addProducto">
        <button type="submit">Añadir producto</button>
    </form>

</body>
</html>
