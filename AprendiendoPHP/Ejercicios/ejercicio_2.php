<?php
$productos = array(
    ["id" => 1,"nombre" => "Iphone","precio" => 10,"stock" => 20],
    ["id" => 2,"nombre" => "Silla","precio" => 100,"stock" => 0],
    ["id" => 3,"nombre" => "Mesa","precio" => 1000,"stock" => 100],
    ["id" => 4,"nombre" => "Cable","precio" => 1,"stock" => 10]


)?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        * {
            box-sizing: border-box;
        }
        body, html {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        #contenido {
            width: 75%;
            max-width: 350px;
            height: 100dvh;
            margin: 0 0 0 auto;
        }
        #content {
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6);
            padding: 15px 0;
        }
        .item {
            width: 90%;
            margin: 0 auto 15px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            row-gap: 10px;
            background-color: ghostwhite;
            border-radius: 10px;
            padding: 10px;
        }
        .title-item {
            display: flex;
            flex-flow: row nowrap;
            align-items: center;
            justify-content: space-around;
        }
        .item p {
            margin: 0;
            color: darkblue;
        }
    </style>
    <div id="contenido">
        <div id="content">
            <?php
                foreach ($productos as $producto) {

            ?>
            <div class="item">
                    <div class="title-item">
                        <p>ID: <?php echo $producto["id"] ?> </p>
                        <p> <?php echo $producto["nombre"] ?></p>
                        <?php
                        if ($producto["stock"] === 0) {
                            echo "<span>Sin stock</span>";
                        }
                        else if ($producto["stock"] >= 100) {
                            echo "<span>Premium</span>";
                        }
                        ?>
                    </div>
                    <p>
                        <?php echo $producto["precio"] ?>
                    </p>
            </div>
                    <?php
                }
            ?>
        </div>
    </div>
</body>
</html>
