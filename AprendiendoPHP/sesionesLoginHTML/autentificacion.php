
<?php


autentificarUsers($usuario, $password){
    session_start();

    include_once ("users.php");

    $existe = false;
    $cont = 0;
    $_SESSION["mensaje"] = "Introduce correctamente los datos.";
    while ($existe == false && $cont < count($_SESSION["usuarios"])) {
        if ($_SESSION[$usuario][$cont]["usuario"] === $usuario) {
            if ($_SESSION[$usuario][$cont]["password"] == $password) {
                $_SESSION["mensaje"] = "Bienvenido " . $usuario["nombre"];
                $existe = true;
            }
        }
        $cont++;
    } return $existe;
}
?>
