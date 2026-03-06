<?php
    if($_SERVER["REQUEST_URI"] != "/Entorno_Servidor/AprendiendoPHP/sesionesLoginHTML/index.php" ) {
        header("Location: ./index.php");
        exit();
    }
?>
<div class="contenedor">
    <p id="p">Introduce tus datos</p>
    <form method="POST" action="index.php" id="formulario">
        <label for="usuario">Usuario</label>
        <input type="text" name="usuario" id="usuario">
        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <button type="submit">Enviar</button>
    </form>
    <?php
    if (isset($_SESSION["mensaje"])) {
        ?> <p> <?php echo $_SESSION["mensaje"] ?></p>
        <?php
        unset($_SESSION["mensaje"]);
    }

    ?>
</div>