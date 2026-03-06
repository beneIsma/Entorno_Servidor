<?php
//Para acceder a una variable del archivo de una sesion siempre hay q iniciar la sesion.
//session_start() crea una sesión o reanuda la actual basándose en un
// identificador de sesión pasado a través de una solicitud GET o POST, o pasado a través de una cookie.
//El exit lo ponemos para no romper php despues del exit no se puede poner logica.
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: ./panelControl.php");
    exit();
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aprendiendo sesiones</title>
</head>
<body>
    <form method="POST" action="login.php">
        <input type="text" name="user" id="usuario" placeholder="Usuario">
        <input type="password" name="contra" id="contra" placeholder="Contraseña">
        <button type="submit">Entrar</button>
    </form>
    <?php
    //Si existe la variable error, nos muestra el mensaje de error y acto seguido lo borramos
    //Este resultado se vera al actualizar la pagina.
        if (isset($_SESSION["error"])){
            echo "<p>" . $_SESSION["error"]["mensaje"] . "</p>";
            unset($_SESSION["error"]);
        }

    ?>
</body>
</html>
