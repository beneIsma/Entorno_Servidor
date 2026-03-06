<?php
    $tieneCoche = false;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    p {
        color: blue;
    }
</style>
<body style="background-color: gold;">
    <h1 style="color: red;">Hola mundo</h1>
    <?php
    /*& El aspersan es una variable y el echo es 
     para llamar a la variable y el print se utiliza para 
     llamar a la variable y pintarla, retorna un valor numerico.
    */
     $saludar = "Hola mundo desde PHP";
     print($saludar);
     ?><br><br><?php
     
    print($saludar);
    echo $saludar;
    print($saludar);
    $valorPrint = print($saludar);
    echo $valorPrint;
    //Tambien se puede utilizar html en php.
    //Con el . se usa para concatencar.
    echo "<br><p> Hola a todos <p><br>";
    echo $tieneCoche . '--> 1 es true y 0 es false';
    ?>
    <p>Esto es un texto</p>
    <?php
    echo $saludar;
    $tieneCoche = false;
    ?>
    
    <?php
        if ($tieneCoche == true) {
        ?>
        <h5>SI TIENE COCHE</h5>
        <?php
        }else {
        ?>
        <br><button type= "button">No tiene</button><br>
        <?php
        }
        ?>
</body>
</html>