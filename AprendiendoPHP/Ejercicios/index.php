<?php
// El require lo que hace es cargar el archivo
// una sola vez, si en vez de requiere_once pongo
// solo requiere y lo quiero cargar dos veces me va
// a dar fatal error porque ya lo carga antes.
    require_once "Persona.php";
    $persona = new Persona("1","Isma",25,"Madrid");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <p><?php
            echo "Hola" . $persona->getNombre() . "<br>" . $persona->ordenarProductos();
        ?></p>
</body>
</html>
