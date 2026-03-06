<?php
function agregarAlumno($alumno) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nuevoAlumno = [
            "nombre" => $_POST["nombre"],
            "apellido" => $_POST["apellido"],
            "grado" => $_POST["grado"]
        ];
        array_push($alumno,$nuevoAlumno);
    }
    return $alumno;
}
?>
