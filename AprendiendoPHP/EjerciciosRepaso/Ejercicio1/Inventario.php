<?php

class Inventario {
    private array $inventario;

    public function __construct(){
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION["inventario"])){
            $_SESSION["inventario"] = [];
            $this->inventario = $_SESSION["inventario"];
        }else {
            $this->inventario = $_SESSION["inventario"];
        }
    }

    function añadirProducto($sku, $nombre, $precio, $stock){
        for ($i=0; $i < count($_SESSION["inventario"]); $i++) {
            if ($_SESSION["inventario"][$i]["sku"] == $sku) {
                $_SESSION["error"] = "El producto ya existe";
                $this->redireccionar();
            }else if ($precio < 0) {
                $_SESSION["error"] = "El precio no puede ser menor que 0";
                $this->redireccionar();
            }else if ($stock < 0) {
                $_SESSION["error"] = "El stock no puede ser menor que 0";
                $this->redireccionar();
            }
        }
            array_push($_SESSION["inventario"], ["sku" =>$sku,"nombre"=> $nombre,"precio"=> $precio,"stock"=> $stock]);
            $this->redireccionar();
    }

    function redireccionar(){
        header("Location: index.php");
        exit();
    }
    function mostrarHTML(){
        if (empty($this->inventario)){
            echo "<p>No hay productos en el inventario</p>";
        }else {
            echo "<h2>Productos</h2>";
            foreach ($this->inventario as $producto){
                echo "<strong>Id: </strong>" . $producto["sku"] . "<br>";
                echo "<strong>Nombre: </strong>" . $producto["nombre"] . "<br>";
                echo "<strong>Precio: </strong>" . $producto["precio"] . "<br>";
                echo "<strong>Stock: </strong>" . $producto["stock"] . "<br>";
                ?>
                <form method="post">
                    <input type="number" name="precio">
                    <input type="hidden" name="sku" value="<?php echo $producto["sku"]; ?>">
                    <input type="hidden" name="tipo" value="modificarUnProducto">
                    <button type="submit">Modificar precio</button>
                </form>
                <form method="post">
                    <input type="hidden" name="sku" value="<?php echo $producto["sku"]; ?>">
                    <input type="hidden" name="tipo" value="eliminarUnProducto">
                    <button type="submit">Borrar producto</button>
                </form><hr>
                <form method="post">
                    <input type="hidden" name="tipo" value="vaciarInventario">
                    <button type="submit">Vaciar inventario</button>
                </form>
                <?php
            }
        }
    }

    function eliminarUnProducto($sku){
        for ($i=0; $i < count($_SESSION["inventario"]); $i++) {
            if ($_SESSION["inventario"][$i]["sku"] == $sku) {
                unset($_SESSION["inventario"][$i]);
            }
        }
        $this->redireccionar();
    }

    function modificarPrecio($sku, $precio){
        for ($i=0; $i <= count($_SESSION["inventario"]); $i++) {
            if ($_SESSION["inventario"][$i]["sku"] == $sku) {
                $_SESSION["inventario"][$i]["precio"] = $precio;
            }
        }
        $this->redireccionar();
    }

    function vaciarInventario(){
        unset($_SESSION["inventario"]);
        $this->redireccionar();
    }

    function mostrarInformeInventario(){
        foreach ($this->inventario as $producto){
            echo "<p>Producto: " . $producto["nombre"] . " | " . "Hay " . $producto["stock"] . " unidades | " . "Precio: " . ($producto["precio"]*$producto["stock"]) . "€</p>";
        }
    }
}

?>