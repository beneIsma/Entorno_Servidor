<?php

require_once "Profile.php";
$profile = new Profile();
unset($_SESSION["mensajeNombre"]);
unset($_SESSION["mensajeEmail"]);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    unset($_SESSION["error"]);
    if ($_POST["tipo"] == "logearPerfil") {
        $firstName = $_POST["firstName"];
        $email = $_POST["email"];
        $result = filter_var($email, FILTER_VALIDATE_EMAIL);
        if ($firstName == "" || $email == "") {
            $_SESSION["error"] = "Por favor introduce todos los campos";
        }else if ($firstName != "" && $result) {
            $profile->logear($firstName, $email);
        }else if (!$result) {
            $_SESSION["error"] = "Email no válido";
        }
    }
    if ($_POST["tipo"] == "editarNombre") {
        $usuario = $_POST["usuario"];
        $newName = $_POST["newName"];
        $profile->editarNombre($usuario, $newName);
    }
    if ($_POST["tipo"] == "editarEmail") {
        $usuario = $_POST["usuario"];
        $newEmail = $_POST["newEmail"];
        $profile->editarEmail($usuario, $newEmail);
    }
    if ($_POST["tipo"] == "cerrarSesion") {
        $profile->logout();
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfil con sesión</title>
</head>
<?php if (empty($_SESSION["profile"])){?>
    <body style="background-color: antiquewhite;">
    <form method="post">
        <input type="text" name="firstName" placeholder="Usuario">
        <input type="email" name="email" placeholder="Email">
        <input type="hidden" name="tipo" value="logearPerfil">
        <button type="submit">Iniciar sesión</button>
    </form>
    <?php if (isset($_SESSION["error"])): ?>
        <ul style="color:red;">
            <li><?php echo $_SESSION["error"]; ?></li>
        </ul>
        <?php unset($_SESSION["error"]); ?>
    <?php endif; ?>

    </body>
<?php } else {?>
    <body style="background-color: #424242;"></body>
    <?php
        echo "<h1 style='color: white'>Profile</h1>";
        foreach ($_SESSION["profile"] as $elemento) {
            echo "<p style='color: white'>" . $elemento["Usuario"] . "</p>";
            echo "<p style='color: white'>Estado: Active</p>";
            echo "<p style='color: white'>" . $elemento["Email"] . "</p><br>";
            ?>
            <form method="post">
                <input type="text" name="newName">
                <input type="hidden" name="usuario" value="<?php echo $elemento["Usuario"]; ?>">
                <input type="hidden" name="tipo" value="editarNombre">
                <button type="submit">Editar nombre</button>
            </form>
            <form method="post">
                <input type="email" name="newEmail">
                <input type="hidden" name="usuario" value="<?php echo $elemento["Usuario"]; ?>">
                <input type="hidden" name="tipo" value="editarEmail">
                <button type="submit">Editar email</button>
            </form>
            <?php
            if (isset($_SESSION["mensajeEmail"])) {
                if ($_SESSION["mensajeEmail"] == "Email cambiado correctamente") {
                    echo "<p style='color: green'>" . $_SESSION["mensajeEmail"] . "</p><br>";
                    unset($_SESSION["mensajeEmail"]);
                } else if ($_SESSION["mensajeEmail"] == "Email no válido") {
                    echo "<p style='color: red'>" . $_SESSION["mensajeEmail"] . "</p><br>";
                }   unset($_SESSION["mensajeEmail"]);
            }else if (isset($_SESSION["mensajeNombre"])){
                echo "<p style='color: green'>" . $_SESSION["mensajeNombre"] . "</p><br>";
                unset($_SESSION["mensajeNombre"]);
            }
        }
        ?>
<form method="post">
    <input type="hidden" name="tipo" value="cerrarSesion">
    <button type="submit">Cerrar sesión</button>
</form>
<?php } ?>
</html>
