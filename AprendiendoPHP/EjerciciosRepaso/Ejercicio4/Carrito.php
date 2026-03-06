<?php

class Carrito
{

    public array $carrito;

    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
            $this->carrito = $_SESSION["cart"];
        } else {
            $this->carrito = $_SESSION["cart"];
        }
    }

    public function añadirProducto($name, $price, $qty)
    {
        if (empty($this->carrito)) {
            $newId = 1;
        } else {
            $ultimoItem = end($this->carrito);
            $newId = $ultimoItem["id"] + 1;
        }
        array_push($_SESSION["cart"], ["id" => $newId, "nombre" => $name, "precio" => $price, "stock" => $qty]);
        $this->redireccionar();
    }

    public function eliminarProducto($id)
    {
        for ($i = 0; $i < count($_SESSION["cart"]); $i++) {
            if ($id == $_SESSION["cart"][$i]["id"]) {
                unset($_SESSION["cart"][$i]);
            }
        }
        $_SESSION["cart"] = array_values($_SESSION["cart"]);
        $this->redireccionar();
    }

    public function editarStock($id, $nuevoStock)
    {
        for ($i = 0; $i < count($_SESSION["cart"]); $i++) {
            if ($id == $_SESSION["cart"][$i]["id"]) {
                if ($nuevoStock == 0) {
                    unset($_SESSION["cart"][$i]);
                } else {
                    $_SESSION["cart"][$i]["stock"] = $nuevoStock;
                }
            }
        }
        $_SESSION["cart"] = array_values($_SESSION["cart"]);
        $this->redireccionar();
    }

    public function redireccionar(){
        header("Location: ./index.php");
        exit();
    }

    public function totalCompraCarrito(): float{
        $_SESSION["mensaje"] = "";
        $contador = 0;
        foreach ($_SESSION["cart"] as $item) {
            $contador += $item["precio"] * $item["stock"];
        }
        $subidaConIva = (21 / 100) * $contador;
        $totalBase = $contador + $subidaConIva;
        $_SESSION["total"] = $totalBase;
        //if (isset($_SESSION["total_con_cupon"])) {
        //    $_SESSION["total"] = $_SESSION["total_con_cupon"];
        //} else {
        //    $_SESSION["total"] = $totalBase;
        //}
        return $_SESSION["total"];
    }

    public function aplicarCupon(){
        $totalCompra = $this->totalCompraCarrito();
        $_SESSION["mensaje"] = "";
        if ($totalCompra >= 50 && $totalCompra < 100) {
            $totalConCupon = $totalCompra - ((10 / 100) * $totalCompra);
            $_SESSION["total_con_cupon"] = $totalConCupon;
            $_SESSION["mensaje"] = "Cupón aplicado";
        } else if ($totalCompra >= 100) {
            $_SESSION["mensaje"] = "Envío gratis";
        } else {
            $_SESSION["mensaje"] = "No puedes aplicar el cupón: el total debe ser mayor o igual a 50€.";
        }
    }
}