<?php
require_once "login.php";
//$credenciales = ["Camilo", "12345"];
//$data = login($credenciales[0],$credenciales[1]);
/*require_once en PHP es una sentencia que incluye
 y evalúa un archivo, pero con la diferencia clave de
 que solo lo hará una vez, evitando la inclusión
 múltiple y previniendo errores de redefinición de
funciones o variables
*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Hola<br>";
    $nombre = $_POST["Usuario"];
    $password = $_POST["password"];
    echo $nombre . " " . $password;
    $data = login($nombre, $password);
    }else   {//El servidor recibe un método GET
        $data = ["status" => false, "mesage" => "datos no instanciados"];
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi primer HTML</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
/*En PHP, json_encode() es una función que convierte
datos de PHP (como arrays y objetos) en una cadena
 de texto con formato JSON
*/
//El isset solo comprueba si existe o no la variable data.
if (isset($data) && json_encode($data["status"])){
    include_once("login_screen.php");
    } else {
        include_once("panel_control.php");
        //include_once en PHP incluye y ejecuta
        // el código de un archivo externo solo una
        // vez en un script, evitando la redefinición
        // de funciones o clases si ese archivo ya fue
        // incluido previamente.
    }
?>
</body>
</html>
