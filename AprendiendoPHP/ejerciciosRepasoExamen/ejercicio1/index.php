<?php
/*
 *
 * Crea un formulario con inputs como nombre y grado. También un select para la edad donde se tienen que mostrar opciones del 1 al 100.
 * Estas opciones se deben de ejecutar con un for en php.
 *
 * Utiliza el métdo POST para enviar los datos y muestra los datos enviados en una sección de HTML que debe de aparecer solo cuando se envíen los datos.
 *
 * Ejercicio 2 también.
 * */
session_start();
require_once("helpers.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $grado = $_POST["grado"];

    $err_1 = validateForm($nombre, "nombre");
    $err_2 = validateForm($grado, "grado");

    if ($err_1 != "" || $err_2 != "") {
        $_SESSION["errors"] = [];
        if ($err_1 != "") {
            array_push($_SESSION["errors"], $err_1);
        }
        if ($err_2 != "") {
            array_push($_SESSION["errors"], $err_2);
        }
    }
    else{
        $_SESSION["data"] = $nombre . " - " . $grado;
    }
    header("Location: ./index.php");
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio de repaso 1</title>
</head>
<body>
<?php
if (isset($_SESSION["data"])) {
    ?>
    <p>
        <?php echo $_SESSION["data"]; ?>
    </p>
    <?php
    unset($_SESSION["data"]);
}

if (isset($_SESSION["errors"])) {
    ?>
    <ul>
        <?php
        foreach ($_SESSION["errors"] as $error) {
            echo "<li>" . $error . "</li>";
        }
        ?>
    </ul>
<?php
    unset($_SESSION["errors"]);
}
?>
<form method="post">
    <input type="text" name="nombre" placeholder="Nombre" >
    <select name="grado">
        <?php
        ValueOptions();
        ?>
    </select>
    <button type="submit">Enviar datos</button>
</form>

</body>
</html>








