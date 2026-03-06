<?php
/*
 *
 *  Funciones utilitarias (búsqueda y formato). Estas funciones deben de estar en el programa (código).
 *      - findStudentById(array $estudiantes, int $idUsuario): ?array -> Esta función debe retornar el objeto (array) del estudiante buscado (si existe). Si no existe, retornamos null.
 *
 *      - findCourseById(array $courses, int $idCurso): ?array -> Esta función debe retornar el objeto (array) del curso buscado (si existe). Si no existe, retornamos null.
 *
 *      - fullName(string $first_name, string $last_name): string -> Este array retorna "Nombre Apellidos" como cadena de texto del usuario buscado en findStudentById (si no es null).
 *
 *      - En HTML tenéis que representar el fullName() en un bloque/etiqueta <p></p>. Si no fue encontrado, mostrar en HTML una etiqueta <p>Usuario no encontrado</p>
 *
 *      - Añadir una sección en HTMl (un div), donde aparecerán los correos (emails) de todos los estudiantes. Si no tiene correo, imprimir "no-email@epsum.school". Intentad usar ??
 *
 *      Si queréis añadir más funciones para resolver esto, podéis hacerlo.
 *
 *  Otras funciones
 *      - getStudentGrado(array $grados, int $studentId): void -> Debe imprimir todas las notas del alumno.
 *      - statusFromGrado(float ...values): string -> Retorna "Suspenso" si media < 5, "Aprobado" si media >=5 y < 7, "Notable" si >= 7 y < 9, y "Sobresaliente si >= 9.
 *          - Para sacar la media es suma de todas las notas entre asignaturas totales matriculadas por el estudiante.
 *          - Mostrar en el HTML "suspenso", "aprobado", .... y el nombre del estudiante.
 * */

$estudiantes = [
        ["id" => 1, "first_name" => "pepe", "last_name" => "López", "email" => "pepe@example.com", "status" => "ACTIVE"],
        ["id" => 2, "first_name" => "luis", "last_name" => "Pérez", "email" => null, "status" => "ACTIVE"],
        ["id" => 3, "first_name" => "marta", "last_name" => "Ruiz", "email" => "marta@example.com", "status" => "INACTIVE"],
        ["id" => 4, "first_name" => "diego", "last_name" => "Gómez", "email" => "diego@example.com", "status" => "ACTIVE"],
];

$courses = [
        ["id" => 101, "title" => "Programación I", "credits" => 6],
        ["id" => 102, "title" => "Entorno servidor", "credits" => 5],
        ["id" => 103, "title" => "Entorno web", "credits" => 4]
];

$matriculados = [
        ["studentId" => 1, "courseId" => 101],
        ["studentId" => 1, "courseId" => 102],
        ["studentId" => 2, "courseId" => 101],
        ["studentId" => 2, "courseId" => 103],
        ["studentId" => 3, "courseId" => 101],
        ["studentId" => 4, "courseId" => 102],
];

$grados = [
        ["studentId" => 1, "courseId" => 101, "grade" => 9.2],
        ["studentId" => 1, "courseId" => 102, "grade" => 7.8],
        ["studentId" => 2, "courseId" => 101, "grade" => 5.5],
        ["studentId" => 2, "courseId" => 103, "grade" => 6.3],
        ["studentId" => 3, "courseId" => 101, "grade" => 4.1],
    // Diego no tiene nota aún
];

function estanMatriculados($matriculados, $id)
{
    $matriculado = false;
    foreach ($matriculados as $estudiante) {
        if ($estudiante["studentId"] == $id) {
            $matriculado = true;
        }
    }
    return $matriculado;
}

function notas($grados, $id)
{
    $notas = [];

    foreach ($grados as $grado) {
        if ($grado["studentId"] == $id) {
            array_push($notas, $grado["grade"]);
        }
    }
    print_r($notas);
    return $notas;
}

function statusFromGrado(float ...$values): string
{
    $media = (array_sum($values)) / count($values);
    $mensaje = "";
    if ($media < 5) {
        $mensaje = "Suspenso";
    } elseif ($media >= 5 && $media < 7) {
        $mensaje = "Aprobado";
    } elseif ($media >= 7 && $media < 9) {
        $mensaje = "Notable";
    } else if ($media > 9) {
        $mensaje = "Sobresaliente";
    }
    return $mensaje;
}

function findStudentById(array $estudiantes, int $idUsuario)
{
    $existe = false;
    $cont = 0;
    while ($cont < count($estudiantes)) {
        if ($estudiantes[$cont]["id"] == $idUsuario) {
            $existe = true;
            $nombreCompleto = fullName($estudiantes[$cont]["first_name"], $estudiantes[$cont]["last_name"]);
            echo "<p>$nombreCompleto</p>";
            return $estudiantes[$cont];
        }
        $cont++;
    }
    echo "<p>Usuario no encontrado</p>";
    return null;
}

function findCourseById(array $courses, int $idCurso): ?array
{
    $existe = false;
    $cont = 0;
    while ($cont < count($courses)) {
        if ($courses[$cont]["id"] == $idCurso) {
            $existe = true;
            return $courses[$cont];
        }
        $cont++;
    }
    return null;
}

function fullName(string $first_name, string $last_name): string
{
    return $first_name . " " . $last_name;
}

function mostrarCorreosEstudiantes($estudiantes)
{

    foreach ($estudiantes as $estudiante) {
        if ($estudiante["email"] == null) {
            echo $estudiante["first_name"] . " " . "Email: no-email@epsum.school ";
        } else {
            echo $estudiante["first_name"] . " " . "Email : " . $estudiante["email"] . " ";
        }
    }
}

function getStudentGrado(array $grados, int $studentId)
{
    $notas = [];
    $mensaje = "";
    foreach ($grados as $grado) {
        if ($grado["studentId"] == $studentId) {
            array_push($notas, $grado["grade"]);
        }
    }
    for ($i = 0; $i < count($notas); $i++) {
        echo $notas[$i] . "<br>";
    }
}

?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio estudiantes y grado</title>

    <style>
        #container {
            width: 95%;
            max-width: 500px;
            margin: 20px auto 40px;
        }
    </style>
</head>
<body>
<div id="container">
    <p>
    <?php
    ?><p>Nombre:<?php $estudiante = findStudentById($estudiantes, 2);
        ?></p>
    <p>Array estudiante:<?php print_r($estudiante); ?></p>
    <p>Array curso:
        <?php
        $curso = findCourseById($courses, 101);
        print_r($curso);
        ?>
    </p>
</div>
<div>
    <?php $correos = mostrarCorreosEstudiantes($estudiantes);
    ?><p> <?php echo $correos ?></p>
    <p>
        <?php $notasEstudiante = getStudentGrado($grados, 1);
        echo $notasEstudiante;
        ?>
    </p>
</div>
<div>
    <?php

    $idAlumno = 5;
    if (estanMatriculados($matriculados, $idAlumno)) {
        $notas = notas($grados, $idAlumno);
        $mensaje = statusFromGrado(...$notas);?>
        <p>
        <?php echo $mensaje; ?>
        </p>
    <?php
    }else {
        echo "Alumno no matriculado";
    }
    ?>

    </div>
</body>
</html>