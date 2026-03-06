<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (count($_SESSION["libros"]) == 0) {
    echo "<p>No hay libros disponibles</p>";
}else {
    foreach ($_SESSION["libros"] as $libro) {
        echo "<p>Nombre: " . $libro["nombre"] . "</p>";
        ?>
        <form method="post" action="eliminarLibro.php">
            <input type="hidden" name="nombre" value="<?php echo $libro["nombre"]; ?>">
            <button type="submit">Eliminar</button>
        </form><br>
        <?php
    }
}

?>