<?php
/*include_once  Es para codigo HTML
*requiere_once Es para funcionalidades
*/
require_once ('Auth.php');
$auth = new Auth();
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
include_once ("login.php");
?>
<?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    if ($auth->isLogged($usuario, $password)) {
        $_SESSION["usuario"] = $usuario;
        $_SESSION["password"] = $password;
        header("location: ./panelControl.php");
        exit();
    }else {
        header("location: ./index.php");
        exit();
    }
}
    ?>
</body>
</html>
