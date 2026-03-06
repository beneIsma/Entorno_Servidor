<?php
include_once ("Auth.php");
$auth = new Auth();
if (!isset($_SESSION["user"])) {
    header("location: ./index.php");
        exit();
    }
    ?>

    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Panel Control</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
    <form method="post" class="contenedorPanel">
        <?php
        if (isset($_SESSION["mensaje"])) {
            ?>
            <p id="p2"> <?php echo $auth->login($_SESSION["usuario"],$_SESSION["password"])["mensaje"] ?> </p>
            <?php
            unset($_SESSION["mensaje"]);
        }
        ?>
        <button type="submit" id="boton">Cerrar sesion</button>
    </form>
    </body>
    </html>
<?php
$auth->logout();
?>