<?php
function saludar($nombre = null, $edad = null): void
{
    echo "Hola \n" . $nombre ??= "Isma" . "\n";
    echo "<br>Edad \n" . $edad ??= 25 . "\n";
}

saludar();

function incremento($numero): void
{
    $numero++;
}

$edad = 27;
incremento($edad);
echo $edad;

function incrementarEdad($edad): int
{
    $edad++;
    return $edad;
}

echo "<br>";
$edad = incrementarEdad($edad);
echo $edad;
function incrementarEdadSinReturn(&$edad): void
{
    $edad++;
}

echo "<br>";
incrementarEdadSinReturn($edad);
echo $edad;

function connectionBD(String $host = "localhost", int $port = 3306): void {
    echo "Connected to database: " . $host . ":" . $port;
}
echo "<br>";
echo "<br>";
connectionBD("192.168.1.136", 5432);
echo "<br>";
echo "<br>";

function sumAllItem($array) {
    $total = 0;
    foreach ($array as $item) {
        $total += $item;
    }
    echo $total;
    echo "<br>";
}
echo "<br>";
sumAllItem([1,2,3,4,5]);
//ESTE ARRAY LO QUE HACE ES QUE PUEDES IR INTRODUCIENDO VALORES SIN
// NECESIDAD DE UN ARRAY Y LO VA A IR SUMANDO EN ESTE CASO
function sumAllItemSinArray(int ...$values): void {
    $total = 0;
    foreach ($values as $item) {
        $total += $item;
    }
    echo $total;
    echo "<br>";
}

sumAllItemSinArray(1,2,34,5,67,8,9);
sumAllItemSinArray(1,2,3,4);
sumAllItemSinArray();
//Sumamos todo el contenido de mi array2.
$array2 = [1,2,3,4,5,6,7,8,9];
sumAllItemSinArray(...$array2);


echo "<br>";
echo "<br>";
//El signo de ? significa que el id de puede que este nulo o puede
//que sea un valor integer.

function encontrarUnUsuario(?int $id): ?string {
    if ($id == null) {
        return null;
    }
    return "Isma";
}
$nombre = encontrarUnUsuario(null);
echo $nombre;
echo "<br>";
echo "<br>";


?>
