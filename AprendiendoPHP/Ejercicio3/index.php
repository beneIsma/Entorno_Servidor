<?php
require_once "User.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['tipo'] === 'addUser') {
        $id = $_POST['id'];
        $name = $_POST['nombre'];
        $surname = $_POST['apellidos'];
        $email = $_POST['email'];
        $curso = $_POST['curso'];

        $usuario = new User($id, $name, $surname, $email, $curso, false);
        $usuario->agregarUsuario($usuario);
    }
    if ($_POST['tipo'] === 'cambiarActividad') {
        $id = $_POST['id'];
        foreach ($_SESSION['students'] as &$student) {
            if ($student->id == $id) {
                $student->toggleActivity();
            }
        }
    }

    if ($_POST['tipo'] === 'cambiarEmail') {
        $id = $_POST['id'];
        $email = $_POST['email'];
        foreach ($_SESSION['students'] as &$student) {
            if ($student->id == $id) {
                echo $student->updateEmail($email);
            }
        }
    }
    if ($_POST['tipo'] === 'borrarTodo') {
        unset($_SESSION['students']);
    }
    if ($_POST['tipo'] === 'eliminarUnUsuario') {
        $id = $_POST['id'];
        for ($j = 0; $j < count($_SESSION['students']); $j++) {
            if ($_SESSION['students'][$j]->id == $id) {
                unset($_SESSION['students'][$j]);
                header('Location: ./index.php');
                exit();
            }
       }
    }
}

?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestor de Alumnos</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="id" placeholder="Introduce el id" required>
        <input type="text" name="nombre" placeholder="Introduce el nombre" required>
        <input type="text" name="apellidos" placeholder="Introduce tus apellidos" required>
        <input type="email" name="email" placeholder="Introduce tu email" required>
        <select name="curso">
            <option value="">Curso</option>
            <?php
            for ($i = 1; $i <= 5 ; $i++) {
                echo "<option value='$i'>$i</option>";
                }
            ?>
        </select>
        <input type="hidden" name="tipo" value="addUser">
        <button type="submit">Agregar Alumno</button>
    </form><br>

    <form method="post">
        <input type="hidden" name="tipo" value="borrarTodo">
        <button type="submit">Borrar Todos los alumnos</button>
    </form>
    <?php

        if (empty($_SESSION['students'])) {
            echo "<p>No hay alumnos registrados</p>";
        }else {
            echo "<h1>Alumnos registrados</h1><br>";
            foreach ($_SESSION['students'] as $student) {
                echo "<strong>Id: </strong>" . $student->id . "<br>";
                echo "<strong>Nombre: </strong>" . $student->fullname() . "<br>";
                echo "<strong>Email: </strong>" . $student->email . "<br>";
                echo "<strong>Curso: </strong>" . $student->course . "<br>";
                echo "<strong>Activo: </strong>" . json_encode($student->active) . "<br>";
                ?>
                <form method="POST">
                    <input type="hidden" name="tipo" value="cambiarActividad">
                    <input type="hidden" name="id" value="<?php echo $student->id ?>">
                    <button type="submit">Cambiar actividad</button>
                </form>
                <form method="POST">
                    <input type="hidden" name="tipo" value="cambiarEmail">
                    <input type="hidden" name="id" value="<?php echo $student->id ?>">
                    <input type="email" name="email" placeholder="Nuevo email">
                    <button type="submit">Cambiar email</button>
                </form>
                <form method="post">
                    <input type="hidden" name="tipo" value="eliminarUnUsuario">
                    <input type="hidden" name="id" value="<?php echo $student->id ?>">
                    <button type="submit">Eliminar usuario</button>
                </form>
                <?php
                if (isset($_SESSION['mensaje']) && $_SESSION['mensaje'] === "El email no es valido") {
                    echo "<p style='color: red'>" . $_SESSION['mensaje'] . "</p><br>";
                    unset($_SESSION['mensaje']);
                }else if (isset($_SESSION['mensaje']) && $_SESSION['mensaje'] === "Email cambiado") {
                    echo "<p style='color: green'>" . $_SESSION['mensaje'] . "</p><br>";
                    unset($_SESSION['mensaje']);
                }
                ?><hr>
                <?php
            }
        }
    ?>
</body>
</html>
