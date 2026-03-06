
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
<body style="background-color: yellow;">
    
</body>
</html>
<?php
$edad = 20;
$nota = 0;
if ($edad >= 18) {
    echo "<h1>Es mayor de edad</h1>";
} else {
    echo "Es menor de edad";
}
echo "<br>";
if ($nota >= 8){
    if ($nota > 9) {
        echo 'Tiene matricula de  honor';
    } else {
        echo 'Sobresaliente';
    }
} elseif ($nota < 8 && $nota >= 7) {
    echo 'Notable';
} elseif ($nota < 7 && $nota >= 5) {
    echo 'Suficiente';
} else {
    if ($nota < 1) {
        echo "<p>Tienes que estudiar más</p>";
    } else {
        echo 'Esta suspenso';
    }
}
echo "<br>";
echo "<br>";
$array_1 = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado','domingo'];
for ($i=0; $i < count($array_1) ; $i++) { 
    echo $array_1[$i] . "<br>";
}
echo "<br>";
foreach ($array_1 as $dia) {
    echo $dia . "<br>";
}
echo "<br>";
$i = 0;
while ($i < count($array_1)) {
    echo $array_1[$i] . "<br>";
    $i++;
}
echo "<br>";
$j = 0;
do {
    echo $array_1[$j] . "<br>";
    $j++;
} while ($j < count($array_1));

echo "<br>";

$array_2 = [1,2,3,4,5,6,7];
for ($i = 0; $i < count($array_2) ; $i++) {
    echo $array_2[$i] . "<br>";
}
echo "<br>";   
foreach ($array_2 as $num) {
    echo $num . "<br>";
}
echo "<br>";
$k = 0;
while ($k < count($array_2)) {
    echo $array_2[$k] . "<br>";
    $k++;
}
echo "<br>";


for($i = 0; $i < count($array_1); $i++) {
    echo ($i+1) . "--" . $array_1[$i] . "<br>";
}
echo "<br>";

$cont = null;
for ($i = 0; $i < count($array_2); $i++) {
    if ($array_2[$i] == 2) {
        $cont = $i;
    }
}
echo $cont;
echo "<br>";
 // Array clave-valor
$array_3 = array(
    "nombre" => "Ana",
    "edad" => 25,
    "ciudad" => "Barcelona",
    "colores" => array("rojo", "verde", "azul"),
    "animales" => array(
        "perro" => "Labrador",
        "gato" => "Siames",
        "pez" => "Betta",
        "caballo" => "Isma"
    )
);
foreach ($array_3 as $clave => $valor) {
    if ($clave != "colores" && $clave != "animales") {
        echo "La clave es: " . $clave . "y el valor es: " . $valor . "<br>";
    }
    else {
        foreach ($valor as $item) {
            echo $item . "<br>";
        }
        echo "<br>";
    }
}

echo "<br>";
$array_ejercicio_productos = array(
    [
    "id" => 1,
    "name" => "leche",
    "price" => 2.50,
    "category" => "lacteos",
    "stock" => true],
    [
    "id" => 2,
    "name" => "manzana",
    "price" => 2.50,
    "category" => "fruta",
    "stock" => true],
    [
    "id" => 3,
    "name" => "tomate",
    "price" => 1.50,
    "category" => "verdura",
    "stock" => false
    ],
    [
    "id" => 4,
    "name" => "pera",
    "price" => 1.50,
    "category" => "fruta",
    "stock" => false
    ]
);



$carrito = array(
    ["product_id" => 1, "qty" => 2],
    ["product_id" => 2, "qty" => 5],
    ["product_id" => 3, "qty" => 1]
);

foreach ($carrito as $item) {
    echo "El producto con id " . $item['product_id'] . " tiene una cantidad de " . $item['qty'] . "<br>";
}
echo "<br>";
foreach ($array_ejercicio_productos as $item) {
        if ($item["stock"] == false) {
            echo "El producto: " . $item["name"] . " no está en stock<br>";
    } else {
        echo "El producto: " . $item["name"] . " está en stock<br>";
    }
}
echo "<br>";
foreach ($carrito as $item) {
    foreach ($array_ejercicio_productos as $producto) {
        if ($item['product_id'] == $producto['id']) {
            echo "El producto: " . $producto['name'] . " si esta en el carrito" . "<br>";
        }
    }
}
echo "<br>";
$cuenta = 0;
foreach ($carrito as $item) { 
    foreach ($array_ejercicio_productos as $producto) {
        if ($item['product_id'] == $producto['id']) {
            echo "El producto: " . $producto['name'] . " precio a pagar = " . $item['qty'] * $producto['price'] . "<br>";
            $cuenta += $producto['price'] * $item['qty'];
        }
    }
}
echo $cuenta;

echo "<br><br>";



?>