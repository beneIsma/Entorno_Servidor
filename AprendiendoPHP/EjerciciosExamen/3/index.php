<?php
require_once "Libro.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["library"])) {
    $_SESSION["library"] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["tipo"] == "agregarLibro") {
        $titulo = $_POST["titulo"];
        $autor = $_POST["autor"];
        $nPag = $_POST["nPaginas"];
        $libro = new Libro($titulo,$autor,$nPag);
        $_SESSION["library"][] = $libro;
        header("Location: ./index.php");
        exit();
    }
    if ($_POST["tipo"] == "eliminarLibro") {
        $titulo = $_POST["titulo"];
        for ($i = 0; $i <= count($_SESSION["library"]); $i++) {
            if ($_SESSION["library"][$i]->titulo == $titulo) {
                unset($_SESSION["library"][$i]);
            }
        }
        header("Location: ./index.php");
        exit();
    }
    if ($_POST["tipo"] == "vaciar") {
        unset($_SESSION["library"]);
    }

}

?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión</title>
</head>
<body>
    <form method="post">
        <input type="hidden" name="tipo" value="vaciar">
        <button type="submit">Vaciar libreria</button>
    </form>
    <form method="post">
        <input type="text" name="titulo" placeholder="Titulo">
        <input type="text" name="autor" placeholder="Autor">
        <input type="number" min="1" name="nPaginas" placeholder="Número de páginas">
        <input type="hidden" name="tipo" value="agregarLibro">
        <button type="submit">Agregar libro</button>
    </form>

    <?php if (empty($_SESSION["library"])) {
        echo "<h1> No hay libros registrados</h1>";
    } else {
        echo "<h2>Libros registrados</h2>";
        foreach ($_SESSION["library"] as $libro) {
            echo "<strong>Titulo: </strong>" . $libro->titulo . "<br>";
            echo "<strong>Autor: </strong>" . $libro->autor . "<br>";
            echo "<strong>Paginas leídas: </strong>" . $libro->paginas . "<br><br>";
            ?>
    <form method="post">
        <input type="hidden" name="tipo" value="eliminarLibro">
        <input type="hidden" name="titulo" value="<?php echo $libro->titulo ?>">
        <button type="submit">Eliminar libro</button>
    </form>
            <?php
        }
        $libroAux = new Libro("","", 0);
        $total = $libroAux->calculateTotalPages($_SESSION["library"]);
        echo "<h3>Total de páginas registradas: $total</h3>";
    }?>
</body>
</html>
