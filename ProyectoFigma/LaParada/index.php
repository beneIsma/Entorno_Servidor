<?php
session_start();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>La Parada</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
    include_once 'formInicio_Registro.php';
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_POST["inicio"])) {
            header("Location: ./login.php");
            exit();
        } elseif (isset($_POST["registro"])) {
            header("Location: ./registro.php");
            exit();
        }
    }
?>
</body>
</html>
