<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="background-color: yellow;">
    
</body>
</html>
<?php
define("NOMBRE", "isma");
$saludar = "Hola mundo";
$saludar .= "<br>";
echo $saludar;
//echo $saludar . "<br>";
$cont = 1;//1
$cont = $cont + 1; //2
$cont += 1;//3
$cont -= 1;//2
$cont++;//3
$cont--;//2

echo $cont * 3;
$cont = $cont *3;
$cont *= 3;

echo $cont;

$tieneCoche = true;
$edad = null;
$puedeConducir = $tieneCoche && $edad >= 18;
$tieneCoche = !$tieneCoche; //Almacenamos el valor contrario.
echo "<br>";
const PI = 3.14; //Constante que no cambia su valor.
echo "<br>" . PI . "<br>" . Nombre_Usuario;
    ?>