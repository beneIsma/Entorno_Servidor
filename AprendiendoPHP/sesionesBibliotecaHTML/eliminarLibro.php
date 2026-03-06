<?php
session_start();
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = $_POST["nombre"];
    for ($i = 0; $i < count($_SESSION["libros"]); $i++) {
        if ($nombre == $_SESSION["libros"][$i]["nombre"] ) {
            unset($_SESSION["libros"][$i]);
        }
    }
    /*
     * a = [1, 2, 3, 4];
     * unset(borrar el elemento con valor 3);
     * a = [1, 2, ,4];
     * array_values(a) -> [1, 2, 4]
     */
    //El array_values lo que hace es ajustar los valores de la biblioteca en el caso de que haya quedado algun
    //valor vacio, lo eliminaria.
    $_SESSION["libros"] = array_values($_SESSION["libros"]);
    header('Location: ./index.php');
    exit();
}
header('Location: ./index.php');
exit();
?>
