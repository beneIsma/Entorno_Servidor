    <?php
    session_start();
    if (!isset($_SESSION["talleres"])) {
        $_SESSION["talleres"] = ["Fotografia","Programación", "Cocina"];
    }
    if (!isset($_SESSION["asistentes"])) {
        $_SESSION["asistentes"] = [];
    }
    $_SESSION["mensaje"] = [];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];
        $emailValido = filter_var($email, FILTER_VALIDATE_EMAIL);
        $tipoTaller = $_POST["taller"];
        if ($nombre == "") {
            $error = "Ingrese un nombre";
            array_push($_SESSION["mensaje"], $error);
        }else if ($email == "" || !$emailValido) {
            $error = "Ingrese un email válido";
            array_push($_SESSION["mensaje"], $error);
        }else if ($tipoTaller == "") {
            $error = "Ingrese un tipo de taller";
            array_push($_SESSION["mensaje"], $error);
        }else {
            $mensaje = "Has ingresado los datos correctamente";
            array_push($_SESSION["mensaje"], $mensaje);
            array_push($_SESSION["asistentes"], ["nombre"=>$nombre,"email"=> $email,"tipoTaller"=> $tipoTaller]);
        }
        header("Location: ./index.php");
        exit();
    }

    ?>

    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Registro</title>
    </head>
    <body>
        <form method="post">
            <input type="text" name="nombre" placeholder="Nombre">
            <input type="email" name="email" placeholder="Email">
            <select name="taller">
                <option value="">Selecciona el taller</option>
                <?php
                foreach ($_SESSION["talleres"] as $taller) {
                    echo "<option value='$taller'>$taller</option>";
                }
                ?>
            </select>
            <button type="submit">Agregar usuario</button>
        </form>

        <?php if (!empty($_SESSION["mensaje"])) {
                foreach ($_SESSION["mensaje"] as $error) {
                    echo "<ul><li>" . $error . "</li></ul>";
                }
        }
                if (empty($_SESSION["asistentes"])) {
                    echo "<h1> No hay usuarios registrados</h1>";
                }else {
                    echo "<h2>Usuarios registrados</h2>";
                    foreach ($_SESSION["asistentes"] as $asistente) {
                        echo "<strong>Nombre: </strong>" . $asistente["nombre"] . "<br>";
                        echo "<strong>Email: </strong>" . $asistente["email"] . "<br>";
                        echo "<strong>Taller: </strong>" . $asistente["tipoTaller"] . "<br><br>";
                    }

        } ?>
    </body>
    </html>
