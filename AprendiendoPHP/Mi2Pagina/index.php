<?php
function login($email, $password){
    $alumnos = [
            ["email" => "isma@gmail.com", "password" => "12345", "nombre" => "Ismael", "rol" => "asesino"],
            ["email" => "diana@gmail.com", "password" => "123", "nombre" => "Diana", "rol" => "enfermera"],
            ["email" => "juan@gmail.com", "password" => "1234", "nombre" => "Juan", "rol" => "mendigo"],
    ];
    $existeUsuario = false;
    $contador = 0;
    $mensaje = "Usuario no existe";
    while ($contador < count($alumnos) && $existeUsuario == false) {
        if ($alumnos[$contador]["email"] == $email) {
            if ($alumnos[$contador]["password"] == $password) {
                $mensaje = "Hola" . " " . $alumnos[$contador]["nombre"] . " " . "Rol: " . $alumnos[$contador]["rol"] . "<br>";
                $existeUsuario = true;
            } else {
                $mensaje = "contraseña incorrecta<br>";
            }
        }
        $contador++;
    }
    return ["status" => json_encode($existeUsuario), "mensaje" => $mensaje];
}

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST["email"];
        $password = $_POST["password"];
        $datos = login($email, $password);
    }
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
</head>
<body>
    <?php
        if(isset($datos) && json_decode($datos["status"])) {
            include_once("control.php");
        }else {
            include_once("loginForm.php");
        };

    ?>
</body>
</html>
