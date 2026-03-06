<?php
require_once "Account.php";
session_start();
if (!isset($_SESSION["account"])){
    $_SESSION["account"] = [];
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["tipo"] == "agregarUsuario") {
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $account = new Account($nombre, $email, false, $password);
        $_SESSION["account"][] = $account;
        header("Location: ./index.php");
        exit();
    }
    if ($_POST["tipo"] == "activarCuenta") {
        $email = $_POST["email"];
        foreach ($_SESSION["account"] as &$account) {
            if ($account->getEmail() == $email) {
                $account->activate();
            }
        }
        unset($account);
        header("Location: ./index.php");
        exit();
    }
    if ($_POST["tipo"] == "login") {
        $nombre = $_POST["nombre"];
        $password = $_POST["password"];
        foreach ($_SESSION["account"] as &$account) {
            if ($account->getPassword() == $password && $account->getUsername() == $nombre) {
                $_SESSION["mensaje"] = "<p style='color: green'>Bienvenido " . $account->getUsername() . "</p>";
            }else {
                $_SESSION["mensaje"] = "<p style='color: red'>Introduce correctamente los campos</p>";
            }
        }
        header("Location: ./index.php");
        exit();
    }
    if ($_POST["tipo"] == "reset") {
        unset($_SESSION["account"]);
        unset($_SESSION["mensaje"]);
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
    <title>Portal de usuarios</title>
</head>
<body>
    <form method="post">
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Contraseña">
        <input type="hidden" name="tipo" value="agregarUsuario">
        <button type="submit">Agregar usuario</button>
    </form>

    <?php if (empty($_SESSION["account"])) {
        echo "<h1>No hay usuarios registrados.</h1>";
    } else {
        echo "<h1>Usuarios registrados</h1>";
        foreach ($_SESSION["account"] as $account) {
            echo "<strong>Nombre: </strong>" . $account->getUsername() . "<br>";
            echo "<strong>Estado: </strong>" . json_encode($account->isActive()) . "<br>";
            if (!$account->isActive()) {?>
                <form method="post">
                <input type="hidden" name="email" value="<?php echo $account->getEmail(); ?>">
                <input type="hidden" name="tipo" value="activarCuenta">
                <button type="submit">Activar cuenta</button>
            </form>
                <?php }
            ?>

        <?php
        }
    }

    ?><br><br><hr>
<h3>Iniciar sesión</h3>
<form method="post">
    <input type="hidden" name="tipo" value="login">
    <input type="text" name="nombre" placeholder="Nombre de usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Enviar</button>
</form>

<?php if (isset($_SESSION["mensaje"])) {
    echo $_SESSION["mensaje"];
}
?>

    <form method="post">
        <input type="hidden" name="tipo" value="reset">
        <button type="submit">Reiniciar sistema</button>
    </form>

</body>
</html>
