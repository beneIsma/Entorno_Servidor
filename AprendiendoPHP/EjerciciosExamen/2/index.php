<?php
session_start();
if (!isset($_SESSION["visits"])) {
    $_SESSION["visits"] = 0;
} else {
    $_SESSION["visits"]++;
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["tipo"] == "eliminarContador") {
    unset($_SESSION["visits"]);

    header("location: ./index.php");
    exit();
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WEB</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<style>
</style>
    <?php if (isset($_SESSION["visits"])) {
            echo "<h1>El usuario ha recargado la página " . $_SESSION["visits"] . " veces</h1>";
    }
        if (isset($_SESSION["visits"])) {?>
            <div class="contenedor">
                <form method="post">
                    <input type="hidden" name="tipo" value="eliminarContador">
                <button type="submit">Reiniciar</button>
                </form>
            </div>
        <?php } ?>

</body>
</html>
