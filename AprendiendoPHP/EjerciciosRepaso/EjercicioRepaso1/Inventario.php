<?php

class Inventario{
    public $sku, $nombre, $precio, $stock;

    public function __construct(){
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['inventario'])) {
            $_SESSION['inventario'] = [];
        }
        if (!isset($_SESSION['contador'])) {
            $_SESSION['contador'] = 1;
        }else {
            $_SESSION['contador']++;
        }
    }

    public function agregarProducto($nombre, $precio, $stock){
        if (empty($_SESSION['inventario'])) {
            $sku = 1;
        }else {
            $sku = count($_SESSION['inventario']) + 1;
        }
        array_push($_SESSION['inventario'], ["sku"=>$sku,"nombre"=>$nombre,"precio"=> $precio,"stock"=>$stock]);
        $this->redirigir();
    }

    public function mostrarHTML(){
        if (empty($_SESSION['inventario'])) {
            echo "<h1>No hay inventario</h1>";
        }else {
            ?>
                <table border="1">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nombre</th>
                            <th>Stock</th>
                            <th>Precio</th>
                            <th>Eliminar</th>
                            <th>Modificar</th>
                        </tr>
                        <tr>
                            <?php foreach ($_SESSION['inventario'] as $producto) {
                                echo "<tr>";
                                echo "<td>" . $producto["sku"] . "</td>";
                                echo "<td>" . $producto["nombre"] . "</td>";
                                echo "<td>" . $producto["precio"] . "</td>";
                                echo "<td>" . $producto["stock"] . "</td>";
                                echo "<td>";
                                echo "<form method='post'>
                                            <input type='hidden' name='tipo' value='eliminarProducto'>
                                            <input type='hidden' name='id' value='". $producto['sku'] . "'>
                                            <button type='submit'>Eliminar producto</button>
                                    </form>
                                    </td>";
                                echo "<td>";
                                echo "<form method='post'>
                                            <input type='number' min='1' name='nuevoPrecio' placeholder='Nuevo precio'>
                                            <input type='hidden' name='tipo' value='modificarProducto'>
                                            <input type='hidden' name='id' value='". $producto['sku'] . "'>
                                            <button type='submit'>Modificar producto</button>
                                    </form>
                                    </td>";
                                echo "</tr>";
                            }?>
                        </tr>
                    </thead>
                </table>
            <?php
        }
    }

    /*public function mostrarHTML(){
        foreach ($_SESSION['inventario'] as $producto) {
            echo "<strong>Id: </strong> ". $producto["sku"] . "<br/>";
            echo "<strong>Nombre: </strong> ". $producto["nombre"] . "<br/>";
            echo "<strong>Precio: </strong> ". $producto["precio"] . "<br/>";
            echo "<strong>Stock: </strong> ". $producto["stock"] . "<br/>";
            ?>
            <form method="post">
                <input type="hidden" name="tipo" value="eliminarProducto">
                <input type="hidden" name="id" value="<?php echo $producto["sku"]; ?>">
                <button type="submit">Eliminar producto</button>
            </form>

            <form method="post">
                <input type="hidden" name="tipo" value="modificarProducto">
                <input type="hidden" name="id" value="<?php echo $producto["sku"]; ?>">
                <input type="number" min="1" name="nuevoPrecio" placeholder="Nuevo precio">
                <button type="submit">Modificar producto</button>
            </form><hr>
        <?php
    }
}*/

    public function eliminarProducto($id){
        for ($i = 0; $i < count($_SESSION["inventario"]); $i++) {
            if ($_SESSION["inventario"][$i]["sku"] == $id) {
                unset($_SESSION["inventario"][$i]);
            }
        }
        $_SESSION["inventario"] = array_values($_SESSION["inventario"]);
        $this->redirigir();
    }
    public function modificarPrecio($id, $nuevoPrecio){
        for ($i = 0; $i < count($_SESSION["inventario"]); $i++) {
            if ($_SESSION["inventario"][$i]["sku"] == $id) {
                $_SESSION["inventario"][$i]["precio"] = $nuevoPrecio;
            }
        }
        $this->redirigir();
    }

    public function calculo(){
        $productos = [];
        for ($i = 0; $i < count($_SESSION["inventario"]); $i++) {
            $total = 0;
            $total += $_SESSION["inventario"][$i]["precio"] * $_SESSION["inventario"][$i]["stock"];
            array_push($productos, ["nombre"=>$_SESSION["inventario"][$i]["nombre"], "stock"=>$_SESSION["inventario"][$i]["stock"], "inventaryValue"=>$total]);
        }
        return $productos;
    }
    public function mostrarInfo(){
        $arrayProductos = $this->calculo();
        echo "<h1>INVENTARIO</h1>";
        foreach ($arrayProductos as $producto) {
            echo "<strong>Nombre: </strong> ". $producto["nombre"] . "<br/>";
            echo "<strong>Stock: </strong> ". $producto["stock"] . "<br/>";
            echo "<strong>InventaryValue: </strong> ". $producto["inventaryValue"] . "$<br/><br>";
        }
    }

    public function redirigir(){
        header("Location: ./index.php");
        exit();
    }
}