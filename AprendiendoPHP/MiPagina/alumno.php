<?php
$alumnos = [
    ["nombre" => "Ismael", "apellido" => "García", "grado" => "DAW"],
    ["nombre" => "Diana", "apellido" => "García", "grado" => "DAW"],
    ["nombre" => "Juan", "apellido" => "García", "grado" => "DAW"]
];

function meterAlumno($alumno) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nuevoAlumno = [
            "nombre" => $_POST["nombre"],
            "apellido" => $_POST["apellido"],
            "grado" => $_POST["grado"]
        ];
        array_push($alumno, $nuevoAlumno);
    }
    return $alumno;
}
$alumnos = meterAlumno($alumnos);
?>