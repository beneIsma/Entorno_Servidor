<?php
include_once ("Autentificar.php");
$autenticar = new Autentificar();
if(!isset($_SESSION["user"])){
    header("location: ./index.php");
    exit();
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Control</title>
</head>
<body>

    <p> <?php echo $autenticar->login($_SESSION["email"],$_SESSION["password"])["mensaje"]?></p>
</body>
</html>
