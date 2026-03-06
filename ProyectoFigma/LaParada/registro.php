<?php
session_start();
include_once("users.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $password = $_POST["contraseña"];
    addUser($nombre, $email, $password);
    $_SESSION["registro_user"] = [
        "nombre" => $nombre,
        "email" => $email,
        "password" => $password
    ];

    header("Location: ./index.php");
    exit();
}
?>

<div class="contenedor_registro">
    <form method="post" class="formulario_registro">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre">
        <label for="email">Email</label>
        <input type="email" name="email">
        <label for="password">Contraseña</label>
        <input type="password" name="contraseña">
        <button type="submit">Enviar</button>
    </form>
</div>
