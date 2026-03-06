<?php
session_start();
if (!isset($_SESSION["libros"])) {
    $_SESSION["libros"] = [];
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblioteca</title>
</head>
<body>
    <h1>Biblioteca</h1>
    <?php
    include_once ("misLibros.php");
    ?>
    <form method="post" action="eliminarTodosLosLibros.php">
        <button type="submit">Eliminar todos los libros</button>
    </form><br>
    <form method="POST" action="agregarLibro.php">
        <label>Nombre</label>
        <input type="text" name="nombre">
        <button type="submit">Agregar libro</button>
    </form>
</body>
</html>