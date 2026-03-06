<?php

require "Tarea.php";
$gestor = new Tarea();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["tipo"] == "crearTarea") {
        $titulo = $_POST["titulo"];
        $prioridad = $_POST["prioridad"];
        $gestor->crearTarea($titulo, $prioridad);
    }
    if ($_POST["tipo"] == "eliminarTarea") {
        $id = $_POST["id"];
        $gestor->eliminarTarea($id);
    }
    if ($_POST["tipo"] == "cambiarDone") {
        $id = $_POST["id"];
        $gestor->cambiarDone($id);
    }
    if ($_POST["tipo"] == "editarPrioridad") {
        $id = $_POST["id"];
        $prioridad = $_POST["prioridad"];
        $gestor->editarPrioridad($id, $prioridad);
    }
}
?>


<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestor de Tareas</title>
</head>
<body>
    <h1>Crear tarea</h1>
    <form method="post">
        <input type="text" name="titulo" placeholder="Titulo de la tarea" required>
        <select name="prioridad">
            <option value="">Prioridad</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>
        <input type="hidden" name="tipo" value="crearTarea">
        <button type="submit">Crear tarea</button>
    </form>
    <?php
        if (empty($_SESSION["Tareas"])) {
            echo "<p>No hay tareas</p>";
        }else {
            echo "<h2>Tareas</h2><br>";
            foreach ($_SESSION["Tareas"] as $tarea) {
                echo "<strong>Id: </strong>" . $tarea["id"] . "<br>";
                echo "<strong>Titulo: </strong>" . $tarea["titulo"] . "<br>";
                echo "<strong>Prioridad: </strong>" . strtoupper($tarea["prioridad"]) . "<br>";
                echo "<strong>Done: </strong>" . strtoupper(json_encode($tarea["done"])) . "<br>";

                ?>
                <form method="post">
                    <input type="hidden" name="tipo" value="eliminarTarea">
                    <input type="hidden" name="id" value="<?php echo $tarea["id"]; ?>">
                    <button type="submit">Eliminar tarea</button>
                </form><br>

                <form method="post">
                    <input type="hidden" name="tipo" value="cambiarDone">
                    <input type="hidden" name="id" value="<?php echo $tarea["id"]; ?>">
                    <button type="submit">Cambiar done</button>
                </form><br>

                <form method="post">
                    <select name="prioridad">
                        <option value="">Editar prioridad</option>
                        <?php
                            if ($tarea["prioridad"] == "high") {
                                echo "<option value='low'>Low</option>";
                                echo "<option value='medium'>Medium</option>";
                            }else if ($tarea["prioridad"] == "medium") {
                                echo "<option value='high'>High</option>";
                                echo "<option value='low'>Low</option>";
                            }else if ($tarea["prioridad"] == "low") {
                                echo "<option value='high'>High</option>";
                                echo "<option value='medium'>Medium</option>";
                            }
                        ?>
                    </select>
                    <input type="hidden" name="tipo" value="editarPrioridad">
                    <input type="hidden" name="id" value="<?php echo $tarea["id"]; ?>">
                    <button type="submit">Cambiar prioridad</button>
                </form><hr>
                <?php
            }
            echo $gestor->mostrarContador();
        }

    ?>
</body>
</html>
