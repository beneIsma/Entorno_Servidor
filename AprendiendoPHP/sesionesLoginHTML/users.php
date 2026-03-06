<?php

function getUsers():array{
    //Funcion para comunicarnos con la PDO(COMUNICACION DE CONEXION CON PHP) y la BBDD
    $users = [
        ["usuario" => "ismael",
            "password" => 1]
    ];
    return $users;
}