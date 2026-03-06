<?php
$array_1 = ['hola',3.2,10,true];
$array_2 = array('hola',3.2,10,true);
echo "<br>" . $array_1[1];
echo "<br>";
array_push($array_1, false, "uva", "mango"); //Pone el elemento al final del array
print_r($array_1);
array_unshift($array_1, "pera"); //Pone el elemento al principio del array.
array_pop($array_1); //Elimina el ultimo elemento del array
echo "<br>" . "<p>Despues del unshift y del pop</p>";
print_r($array_1); //Imprime el array completo
array_shift($array_1); //Elimina el primer elemento del array
echo "<br>";
print_r($array_1);
$array_3 = array_merge($array_1, $array_2);
echo "<br>";
print_r($array_3);

echo "<br>";
echo "<br>" . "<p> Array encodeado en forma de json <p>";
echo json_encode($array_3);
echo "<br><br>";
print_r($array_3);
echo "<br>";
echo json_encode(in_array("uva", $array_3)); //Devuelve true o false si el elemento esta en el array.
//Convierte el array en un string json.
echo "<br>";
echo count($array_3); //Cuenta los elementos del array.
sort($array_3); //Ordena el array de forma ascendente.
echo "<br>";
print_r($array_3);
asort($array_3); // //Ordena el array de forma descendente.
echo "<br>";
print_r($array_3);

$array_4 = array(
 "nombre" => "Juan",
 "edad" => 30,
 "ciudad" => "Madrid");
echo "<br>";
print_r($array_4);
echo "<br>";
echo $array_4["nombre"]; //Accedemos al elemento del array asociativo.
print_r(array_keys($array_4)); //Devuelve las claves del array asociativo.
echo "<br>";
print_r(array_values($array_4)); //Devuelve los valores del array asociativo.
echo "<br>";
print_r(json_encode(in_array("Juan", $array_4))); //Devuelve true o false si el elemento esta en el array.
echo "<br>";
echo json_encode(array_key_exists("tieneCoche", $array_4)); //Devuelve true o false si el valor asignado existe o no en el array asociado.
echo "<br>";
if(array_key_exists("edad", $array_4)) {
    if($array_4["edad"] >= 18) {
        echo "Puede conducir";
    } else {
        echo "No puede conducir";
    }
}
echo "<br>";
print_r (Nombre_Usuario);
?>