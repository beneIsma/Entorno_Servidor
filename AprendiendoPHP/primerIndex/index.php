<?php
//LAS CONSTANTES SIEMPRE EN MAYUSCULAS.CON DEFINE SE PUEDE UTILIZAR LA CONSTANTE EN OTRO ARCHIVO DISTINTO PERO CON EL 
// CONST NO SE PUEDE UTILIZAR EN NINGUN OTRO ARCHIVO SOLO EN DONDE ESTAMOS TRABAJANDO
define("VERSION", "1.0.0");
const PHP_V = 8.2;
define("COPYRIGHT", "ISMA");
define("CREATED", "YYYY-mm-dd");
$a = 10;
$b = "10";
$c = 20;
//Se usa para mostrar el tipo y valor de las variables
var_dump($a == $b);
var_dump($a === $b);

var_dump($a != $c);
var_dump($a < $c);
var_dump($a > $c);
var_dump($a <= $c);
var_dump($a >= $c);

//Operadores especiales combinados
//Da -1 si el valor de la izquierda es menor
//Da 0 si son iguales
//Da -1 si el valor de la izquierda es mayor 
echo 2 <=> 3;
echo 3 <=> 3;
echo 4 <=> 3;
//Operadores nulos
$usuario = null;
if ($usuario) {
    echo "hola ";
}
//Operadores Coalescing
//Agarra el dato de usuario, si ese dato no existe "null" se le asigna a la variable nombre Camilo.
$nombre = $usuario ?? "Camilo";
echo $nombre;

//Operador de fusion nula con asignacion
$color = null;
$color ??= "rojo";
echo "<br>" . $color;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
    <?php echo VERSION; ?>
    <?php echo PHP_V; ?>
    <?php echo PHP_OS; ?>
    <?php echo COPYRIGHT; ?>
    <?php 
    
        
        ?>
    </p>
</body>
</html>