<?php
function login($name, $password) : array{
    $usuarios = [
        ["nombre" => "Camilo", "password" => "12345"],
        ["nombre" => "Isma", "password" => "67890"]
    ];

    $val = false;
    $cont = 0;
    $mensaje = "Usuario no existe";
    while ($cont < count($usuarios)){
        if ($usuarios[$cont]["nombre"] === $name) {
            if ($usuarios[$cont]["password"] === $password){
                $mensaje = "Bienvenido " . $usuarios[$cont]["nombre"] . "<br>";
                $val = true;
            }else {
                $mensaje = "Usuario y/o contraseña incorrectos<br>";
            }
        }
        $cont++;
    }
    return ["status" => json_encode($val),"mesage" => $mensaje];
}
?>