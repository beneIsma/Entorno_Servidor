<?php
require_once "Carrito.php";
$carrito = new Carrito();

if (!isset($_SESSION["error"])) {
    $_SESSION["error"] = [];
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["tipo"] == "addProduct") {
        if ($_POST["nombre"] == "" || $_POST["price"] == "" || $_POST["stock"] == "") {
            array_push($_SESSION["error"],"Por favor ingrese bien todos los campos");
        }else if ($_POST["price"] <0) {
            array_push($_SESSION["error"],"Por favor ingrese el precio del producto > 0");
        } else if ($_POST["stock"] <0) {
            array_push($_SESSION["error"], "Por favor ingrese el stock del producto > 0");
        } else {
            $name = $_POST["nombre"];
            $price = $_POST["price"];
            $stock = $_POST["stock"];

            $carrito->añadirProducto($name, $price, $stock);
        }
    }
    if ($_POST["tipo"] == "eliminarProducto") {
        $id = $_POST["id"];
        $carrito->eliminarProducto($id);
        if (empty($_SESSION["cart"])) {
            unset($_SESSION["cart"]);
        }
    }
    if ($_POST["tipo"] == "vaciarCarrito") {
        unset($_SESSION["cart"]);
    }
    if ($_POST["tipo"] == "editarCantidad") {
        $id = $_POST["id"];
        $nuevaCantidad = $_POST["nuevoStock"];
        $carrito->editarStock($id, $nuevaCantidad);
    }
    if ($_POST["tipo"] == "aplicarCupon") {
        $carrito->aplicarCupon();
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carrito de compra</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <form method="post">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" placeholder="Nombre">
        <label for="price">Precio</label>
        <input type="number" id="price" name="price" placeholder="Precio">
        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" placeholder="Stock">
        <input type="hidden" name="tipo" value="addProduct">
        <button id="btn" type="submit">Enviar</button>
    </form>
    <form method="post">
        <input type="hidden" name="tipo" value="vaciarCarrito">
        <button type="submit">Vaciar el carrito</button>
    </form>
    <?php
        if (isset($_SESSION["error"]) && !empty($_SESSION["error"])) {
            echo "<p>Lista de errores</p>";
            foreach ($_SESSION["error"] as $error) {
                echo "<ul><li>" . $error . "</li></ul>";
            }
        }
        if(empty($_SESSION["cart"])) {
            unset($_SESSION["error"]);

            echo "<p>No hay productos en el carrito</p>";
        }else{
            echo "<h1>Productos en el carrito</h1>";
            foreach ($_SESSION["cart"] as $producto) {
                ?>
                    <?php
                echo "<strong>Id: </strong>" . $producto["id"] . "<br>";
                echo "<strong>Nombre: </strong>" . $producto["nombre"] . "<br>";
                echo "<strong>Precio: </strong>" . $producto["precio"] . "<br>";
                echo "<strong>Stock: </strong>" . $producto["stock"] . "<br>";
                echo "<strong>Subtotal: </strong>" . ($producto["precio"] * $producto["stock"]) . "€<br>";
                    ?>
                <div class="container">
                    <form method="post">
                        <input type="hidden" name="tipo" value="eliminarProducto">
                        <input type="hidden" name="id" value="<?php echo $producto["id"]; ?>">
                        <button type="submit">Eliminar</button><hr>
                    </form>
                    <form method="post">
                        <input type="hidden" name="tipo" value="editarCantidad">
                        <input type="hidden" name="id" value="<?php echo $producto["id"]; ?>">
                        <input type="number" name="nuevoStock">
                        <button id="btnStock" type="submit">Editar stock</button>
                    </form>
                </div><hr>
                <?php
            }

        }
    if (!empty($_SESSION["cart"])) {
        $total = $carrito->totalCompraCarrito();
        echo "<h2>Total => " . $total . "€</h2>";
            ?>
            <form method="post">
                <input type="hidden" name="tipo" value="aplicarCupon">
                <button type="submit">Aplicar cupón</button>
            </form>
            <?php
        if (isset($_SESSION["mensaje"])) {
            echo "<p>" . $_SESSION["mensaje"] . "</p>";
        }
        }

    ?>
</body>
</html>