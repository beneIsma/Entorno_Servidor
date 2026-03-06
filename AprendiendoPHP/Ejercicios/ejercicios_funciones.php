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
 *      - Añadir una sección en HTMl (un div), donde aparecerán los correos (emails) de todos los estudiantes. Si no tiene correo, imprimir "
no-email@epsum.school
". Intentad usar ??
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
        ["id" => 1, "first_name" => "pepe", "last_name" => "López", "email" => "
pepe@example.com
", "status" => "ACTIVE"],
        ["id" => 2, "first_name" => "luis", "last_name" => "Pérez", "email" => null, "status" => "ACTIVE"],
        ["id" => 3, "first_name" => "marta", "last_name" => "Ruiz", "email" => "
marta@example.com
", "status" => "INACTIVE"],
        ["id" => 4, "first_name" => "diego", "last_name" => "Gómez", "email" => "
diego@example.com
", "status" => "ACTIVE"],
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
?>
<?php
function findStudentById(array $estudiantes, int $idUsuario)
{
    $existeEstudiante = false;
    $cont = 0;
    $estudiante = null;
    while (!$existeEstudiante && $cont < count($estudiantes)) {
        if ($estudiantes[$cont]["id"] == $idUsuario) {
            $estudiante = $estudiantes[$cont];
            $existeEstudiante = true;
        }
        $cont++;
    }
    return $estudiante;
}
function findCourseById(array $courses, int $idCurso)
{
    $existeCurso = false;
    $cont = 0;
    $curso = null;
    while (!$existeCurso && $cont < count($courses)) {
        if ($courses[$cont]["id"] == $idCurso) {
            $curso = $courses[$cont];
            $existeCurso = true;
        }
        $cont++;
    }
    echo "<br>";
    return $curso;
}

echo "<br>";
function fullName(string $first_name, string $last_name) {
    return $first_name . " " . $last_name;
}

echo "<br>";
function encontrarEmail(array $estudiantes) {

    foreach ($estudiantes as $estudiante) {
        if ($estudiante["email"] != null) {
            $email = $estudiante["email"];
            echo "<p id='nombrePorEmail'>". "Nombre: " . fullName($estudiante["first_name"], $estudiante["last_name"]) . "  Email: " . $email . "</p>";
        }else {
            echo "<p id='nombreSinEmail'>" . "Nombre: " . fullName($estudiante["first_name"], $estudiante["last_name"]) . "  Email: no-email@epsum.school . </p>";
        }
    }
}

echo "<br>";

function getStudentGrado(array $grados, int $studentId): void {
    $notasEncontradas = false;
    foreach ($grados as $grado) {
        if ($grado["studentId"] == $studentId) {
            echo "<p>Id alumno: " . $grado["studentId"] . " Curso: " . $grado['courseId'] . " Nota: " . $grado['grade'] . "</p><br>";
            $notasEncontradas = true;
        }
    }
    if (!$notasEncontradas) {
        echo "<p>El estudiante con ID $studentId aún no tiene notas.</p><br>";
    }
}
function encontrarNotas(array $grados, int $studentId) {
    $notas = [];
    foreach ($grados as $grado) {
        if ($grado["studentId"] == $studentId) {
            $notas [] = $grado["grade"];
        }
    }
    return $notas;
}
function statusFromGrado(float ...$values): string {

    $suma = array_sum($values);
    $media = $suma / count($values);
    $resultado = null;
    if ($media < 5){
        $resultado = "Suspenso";
    }else if ($media >= 5 && $media < 7){
        $resultado = "Aprobado";
    }else if ($media >= 7 && $media < 9){
        $resultado = "Notable";
    }else if ($media >= 9 && $media < 10){
        $resultado = "Sobresaliente";
    }
    echo "<br>";
    return $resultado;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
<style>
    * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    html, body {
        margin: 0;
        padding: 20px;
        background-color: greenyellow;
    }

    #Nombre, #No_existe {
        max-width: 600px;
        margin: 20px auto;
        padding: 15px 20px;
        border-radius: 8px;
        font-size: large;
        text-align: center;
    }

    #Nombre {
        border: 2px solid green;
        background-color: lightgreen;
        color: darkslategrey;
    }

    #No_existe {
        border: 2px solid firebrick;
        background-color: palevioletred;
        color: red;
    }

    #contenedor {
        max-width: 600px;
        margin: 30px auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        padding: 20px;
    }

    #estudiante {
        margin-bottom: 20px;
    }

    #email{
        background-color: moccasin;
        margin: 8px 0;
        padding: 12px 15px;
        border-left: 5px solid yellowgreen;
        border-radius: 4px;
        font-size: 1rem;
        color: rosybrown;
    }

    h1 {
        font-family: "Calibri Light", "Arial", sans-serif;
        font-size: xx-large;
    }
</style>
<h1>Ismael García Aliseda</h1>
<p>
    <?php
    echo "Objeto: <br>";
    $studenId = 1;
    $estudiante = findStudentById($estudiantes, $studenId);
    if ($estudiante !== null) {
        echo print_r($estudiante) . "<br><p id='Nombre'>Nombre: " . fullName($estudiante["first_name"], $estudiante["last_name"]) . "</p>" . "<br>";
        getStudentGrado($grados,$studenId);
        $notas = encontrarNotas($grados, $studenId);
        $resultado = statusFromGrado(...$notas);
        $nombreCompleto = fullName($estudiante["first_name"], $estudiante["last_name"]);
        echo "<p>La media del alumno $nombreCompleto es $resultado</p><br>";
    } else {
        echo "<p id='No_existe'>No existe el estudiante</p>";
    }
    echo "<br>";
    echo "Objeto: ";
    $curso = findCourseById($courses, 101);
    if ($curso !== null) {
        print_r($curso);
    } else {
        echo "No existe el curso";
    }
    ?>
</p>
<div id="contenedor">
    <div id="estudiante">
        <div id="email">
            <?php
                encontrarEmail($estudiantes);
            ?>
        </div>
    </div>
</div>
</body>
</html>

