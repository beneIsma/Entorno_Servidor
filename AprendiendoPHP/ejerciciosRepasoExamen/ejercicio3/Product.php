<?php

class Product
{

    private array $productos;

    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['productos'])) {
            $_SESSION['productos'] = [];
            $this->productos = $_SESSION['productos'];
        } else {
            $this->productos = $_SESSION['productos'];
        }
    }

    public function productosHTML()
    {
        if (empty($this->productos)) {
            echo "<p>No hay productos disponibles</p>";
        } else {
            foreach ($this->productos as $producto) {
                ?>
                <div>
                    <p><?php echo $producto['nombre']; ?> - <?php echo $producto['precio']; ?>
                        - <?php echo $producto['cantidad']; ?></p>
                    <form method="post">
                        <input type="hidden" name="p1" value="<?php echo $producto['nombre']; ?>">
                        <input type="hidden" name="tipo" value="deleteProducto">
                        <button type="submit">Borrar este producto</button>
                    </form>
                    <form method="post">
                        <input type="text" name="precio" placeholder="Nuevo precio">
                        <input type="hidden" name="p1" value="<?php echo $producto['nombre']; ?>">
                        <input type="hidden" name="tipo" value="editPrecioProducto">
                        <button type="submit">Modificar precio</button>
                    </form>
                </div>
                <?php
            }
        }
    }

    public function addProducto($nombre, $precio, $cantidad)
    {
        array_push($_SESSION['productos'], [
                        "nombre" => $nombre, "precio" => $precio, "cantidad" => $cantidad
                ]
        );
        $this->redirect();
    }

    public function deleteProducto($nombre)
    {
        for ($i = 0; $i < count($_SESSION['productos']); $i++) {
            if ($_SESSION['productos'][$i]['nombre'] == $nombre) {
                unset($_SESSION['productos'][$i]);
            }
        }
        $_SESSION['productos'] = array_values($_SESSION['productos']);
        $this->redirect();
    }

    public function editProducto($precioNuevo, $nombre)
    {
        for ($i = 0; $i < count($_SESSION['productos']); $i++) {
            if ($_SESSION['productos'][$i]['nombre'] == $nombre) {
                $_SESSION['productos'][$i]['precio'] = $precioNuevo;
            }
        }
        $this->redirect();
    }

    private function redirect(): void
    {
        header("Location: ./index.php");
        exit();
    }

}