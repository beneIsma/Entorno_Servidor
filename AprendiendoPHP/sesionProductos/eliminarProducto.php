<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $nombre = $_POST["nombre"];
    for ($i = 0; $i < count($_SESSION["productos"]); $i++) {
        if ($nombre == $_SESSION["productos"][$i]["nombre"]) {
            unset($_SESSION["productos"][$i]);
        }
    }
    $_SESSION["productos"] = array_values($_SESSION["productos"]); //Si hay algun valor vacio, agarra el array original y
    // lo transforma en un array puro,sin dejar elementos vacios.
}

header('Location: ./index.php');
exit();

?>