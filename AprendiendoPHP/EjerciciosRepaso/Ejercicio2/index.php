<?php
require_once "Book.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
//En caso de error borrar todo el array y empezar de 0.
//unset($_SESSION['books']);
if (!isset($_SESSION['books'])) {
    $_SESSION['books'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["tipo"] === "addBook") {
        $isbn = $_POST["isbn"];
        $title = $_POST["title"];
        $author = $_POST["author"];
        $category = $_POST["category"];
        $book = new Book($isbn, $title, $author, $category, true);
        $_SESSION['books'][] = $book;
        header("location: ./index.php");
        exit();
    }
    if ($_POST["tipo"] === "cambiarDisponibilidad") {
        $isbn = $_POST["isbn"];
        $available = $_POST["available"];
        //Ahora $book es una referencia directa al elemento del array.
        //Es decir, los cambios que hagas en $book se reflejan dentro de $_SESSION["books"].
        //
        //Por eso es importante en tu caso, porque tú estás guardando los objetos Book
        // en la sesión y quieres cambiar una propiedad (available) de esos objetos persistidos.
        foreach ($_SESSION["books"] as &$book) {
            if($book->isbn === $isbn){
                if ($book->available) {
                    $book->markAsUnavailable();
                } else {
                    $book->markAsAvailable();
                }
                break;
            }
        }
        //Después de un foreach por referencia, PHP mantiene la referencia de la última iteración activa.
        //
        //Eso significa que si luego vuelves a usar $book sin querer, podrías modificar accidentalmente el último elemento del array. 😬
        //
        //Por eso siempre se recomienda hacer esto al final:
        unset($book);
        header("location: ./index.php");
        exit();
    }
    if ($_POST["tipo"] === "eliminarLibro") {
        $isbn = $_POST["isbn"];
        for ($i = 0; $i < count($_SESSION["books"]); $i++) {
            if ($_SESSION["books"][$i]->isbn === $isbn) {
                unset($_SESSION["books"][$i]);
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
    <title>Biblioteca</title>
</head>
<body>
    <h1>Agregar libro</h1><hr><br>
    <form method="post">
        <input type="text" name="isbn" placeholder="Introduce el isbn" required>
        <input type="text" name="title" placeholder="Introduce el titulo" required>
        <input type="text" name="author" placeholder="Introduce el autor" required>
        <input type="text" name="category" placeholder="Introduce la categoria" required>
        <input type="hidden" name="tipo" value="addBook">
        <button type="submit">Agregar libro</button>
    </form>
    <?php
    if (empty($_SESSION["books"])) {
    echo "<p> No hay libros en la biblioteca </p>";
    }else {
    echo "<h2>Libros</h2><br>";
    foreach ($_SESSION["books"] as $book) {
        echo "<strong>ISBN: </strong>" . $book->isbn . "<br>";
        echo "<strong>Titulo: </strong>" . $book->title . "<br>";
        echo "<strong>Autor: </strong>" . $book->author . "<br>";
        echo "<strong>Categoria: </strong>" . $book->category . "<br>";
        echo "<strong>Disponible: </strong>" . ($book->available ? "✅ Sí" : "❌ No") . "<br>";
        ?>
        <form method="post">
            <input type="hidden" name="isbn" value="<?php echo $book->isbn ?>">
            <input type="hidden" name="available" value="<?php echo $book->available ?>">
            <input type="hidden" name="tipo" value="cambiarDisponibilidad">
            <button type="submit">Cambiar disponibilidad</button>
        </form>
        <form method="post">
            <input type="hidden" name="isbn" value="<?php echo $book->isbn ?>">
            <input type="hidden" name="tipo" value="eliminarLibro">
            <button type="submit">Eliminar</button>
        </form> <hr>
    <?php }
    }
    ?>
</body>
</html>
