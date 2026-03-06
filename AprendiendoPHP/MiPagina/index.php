<?php

include_once("alumno.php");
//require_once me carga los metodos y lo ejecuta.Si no existe da error fatal
//include_once me carga los metodos y lo ejecuta. Si no existe solo da un WARNING


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Alumnos</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<h1 id="alum">Alumnos</h1>
<div class="alumnos">
    <?php

    echo "Lista de alumnos: <br>";

    for ($i = 0; $i < count($alumnos); $i++) {
        echo $i+1 . "-". $alumnos[$i]["nombre"] . " " . $alumnos[$i]["apellido"] . " " . $alumnos[$i]["grado"] . " " . "<br>";
    }
?>
</p>
</div>
<h2>Lista de alumnos</h2>

<h2>Agregar nuevo alumno</h2>
<form method="post">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="apellido">Apellido:</label>
    <input type="text" id="apellido" name="apellido" required>

    <label for="grado">Grado:</label>
    <select id="grado" name="grado" required>
        <option value="">Seleccione un grado</option>
        <option value="DAW">DAW</option>
        <option value="DAM">DAM</option>
        <option value="ASIR">ASIR</option>
    </select>

    <input type="submit" value="Agregar Alumno">
</form>
</body>
</html>