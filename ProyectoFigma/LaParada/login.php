<?php
include_once("Autentificar.php");
include_once("users.php");
$autentificar = new Autentificar();
if (isset($_SESSION["registro_user"])) {
    print_r($_SESSION["registro_user"]);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_email = "";
    if(filter_var($_POST["user_email"],FILTER_VALIDATE_EMAIL)){
        $user_email = $_POST["user_email"]; //email
        $_SESSION["email"] = $user_email;
    }else {
        $user_email = $_POST["user_email"]; //text
        $_SESSION["user"] = $user_email;
    }
    $password = $_POST["contraseña"];
    $_SESSION["password"] = $password;
    if ($autentificar->isLoggedIn($user_email, $password)) {
        header("Location: ./panelControl.php");
        exit();
    }else{
        header("Location: ./login.php");
        exit();
    }
}
?>

<div class="contenedor_login">
    <form method="post" class="formulario_login">
        <label for="User/Email">Usuario/Email</label>
        <input type="text" name="user_email" id="User/Email" placeholder="Introduce tu usuario o email">
        <label for="Contraseña">Contraseña</label>
        <input type="password" name="contraseña" id="Contraseña" placeholder="*********">
        <button type="submit">Enviar</button>
    </form>
</div>

