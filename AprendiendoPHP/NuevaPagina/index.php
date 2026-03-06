<?php
require_once 'agregarAlumno.php';
$alumnos = [
    ["nombre" => "Ismael", "apellido" => "García", "grado" => "DAW"],
    ["nombre" => "Diana", "apellido" => "García", "grado" => "DAW"],
    ["nombre" => "Juan", "apellido" => "García", "grado" => "DAW"]
];
$arrayAlumnos = agregarAlumno($alumnos);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alumnos</title>
</head>
<body>
    <h1>Agregar Alumno</h1>
    <form>
        <label for="Nombre">Nombre</label>
        <input type="text" name="nombre" id="Nombre" required>
        <label for="Apellido">Apellido</label>
        <input type="text" name="apellido" id="Apellido" required>
        <label for="grado">Grado:</label>
        <select id="grado" name="grado" required>
            <option value="">Seleccione un grado</option>
            <option value="DAW">DAW</option>
            <option value="DAM">DAM</option>
            <option value="ASIR">ASIR</option>
        </select>
        <!--<button type="button">Agregar alumno</button>-->
        <input type="submit" value="Agregar Alumno">
    </form>
    <hr>
    <p>Alumnos</p>
    <p>
        <?php
            foreach ($arrayAlumnos as $alumno) {
                echo $alumno["nombre"] . " " . $alumno["apellido"] . " " . $alumno["grado"] .  "<br>";
            }
        ?>
    </p>
</body>
</html>
