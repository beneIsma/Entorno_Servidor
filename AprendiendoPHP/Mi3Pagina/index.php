<?php
function login($email, $password){
    $clientes = [
        [
            'email' => 'juan@gmail.com',
            'password' => '12345',
            'nombre' => 'Juan',
            'tipo_cliente' => 'normal'
        ],
        [
            'email' => 'diana@gmail.com',
            'password' => 'abcde',
            'nombre' => 'Diana',
            'tipo_cliente' => 'premium'
        ]
    ];
        $existe = false;
        $cont = 0;
        $mensaje = "Cliente no existe";
        while ($cont < count($clientes) && $existe == false) {
            if ($clientes[$cont]['email'] == $email) {
                if ($clientes[$cont]['password'] == $password){
                    $mensaje = "Bienvenido" . " " . $clientes[$cont]['nombre'] . " " . "Tipo de cliente " . $clientes[$cont]['tipo_cliente'];
                    $existe = true;
                }else {
                    $mensaje = "Password incorrect";
                }
            }
            $cont++;
        }
        return ["status" => $existe, "mensaje" => $mensaje];
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = $_POST["email"];
        $password = $_POST["password"];
        $datosCliente = login($email, $password);
    }
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inicio sesión</title>
</head>
<body>
    <h1>Iniciar sesión</h1>
    <?php
        if (isset($datosCliente) && json_decode($datosCliente["status"])) {
            include_once "clientePanel.php";
        }else {
            include_once "clienteLogin.php";
        }
    ?>
</body>
</html>
