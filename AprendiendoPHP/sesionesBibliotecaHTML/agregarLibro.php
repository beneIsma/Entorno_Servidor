<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $nombre = $_POST["nombre"];
    array_push($_SESSION["libros"], ["nombre" => $nombre]);
    header('Location: ./index.php');
    exit();
}
header('Location: ./index.php');
exit();
?>
