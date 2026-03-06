<?php
session_start();
//Si no existe la variable usuario lo redirigimos al login.
if (!isset($_SESSION['usuario'])) {
    header("Location: ./index.php");
    exit();
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de control</title>
</head>
<body>
    <p>Estoy en el panel de control</p>

    <form method="post" action="logOut.php">
        <button type="submit">Salir</button>
    </form>
</body>
</html>