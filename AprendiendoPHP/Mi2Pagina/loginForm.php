<?php
    if (isset($datos)) {
        echo $datos["mensaje"];
    }
?>

<form method="post">
    <label for="email">Email</label>
    <input type="email" name="email" required placeholder="Introduce email">
    <label for="password">Contraseña</label>
    <input type="password" name="password" required placeholder="Introduce contraseña">

    <input type="submit" value="Iniciar sesión">

</form>