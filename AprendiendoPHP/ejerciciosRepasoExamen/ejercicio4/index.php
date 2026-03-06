<?php

require_once "Usuario.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["estudiantes"])) {
    $_SESSION["estudiantes"] = [];
}
$estudiantes = $_SESSION["estudiantes"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["tipo"] == "addUsuario") {
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $email = $_POST["email"];
        $curso = $_POST["curso"];
        $usuario = new Usuario($nombre, $apellido, $email, $curso);
        array_push($_SESSION["estudiantes"], $usuario);
        header("Location: ./index.php");
        exit();
    }
    if ($_POST["tipo"] == "modificar") {
        $nombre = $_POST["nombre"];
        foreach ($_SESSION["estudiantes"] as $estudiante) {
            if ($estudiante->getNombre() == $nombre) {
                $estudiante->cambiarActividad();
            }
        }
        header("Location: ./index.php");
        exit();
    }
}
?>


<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio repaso examen 4</title>
</head>
<body>
<?php
if (count($estudiantes) <= 0) {
    echo "<p>No hay estudiantes</p>";
} else {
    foreach ($estudiantes as $estudiante) {
        ?>
            <div>
                <p><?php echo $estudiante->getNombre(); ?></p>
                <p><?php echo !$estudiante->isActivo() ? 'Está desactivado' : 'está activo'; ?></p>
                <form method="post">
                    <input type="hidden" name="tipo" value="modificar">
                    <input type="hidden" value="<?php echo $estudiante->getNombre(); ?>" name="nombre">
                    <button type="submit">Modificar actividad</button>
                </form>
            </div>
        <?php
    }
}
?>

<form style="margin-top: 100px" method="post">
    <input type="text" name="nombre" placeholder="Nombre estudiante">
    <input type="text" name="apellido" placeholder="Apellidos estudiante">
    <input type="email" name="email" placeholder="Correo estudiante">
    <select name="curso">
        <?php
        for ($i = 1; $i <= 5; $i++) {
            echo '<option value="' . $i . '">' . $i . '</option>';
        }
        ?>
    </select>
    <input type="hidden" name="tipo" value="addUsuario">
    <button type="submit">Enviar</button>
</form>
</body>
</html>