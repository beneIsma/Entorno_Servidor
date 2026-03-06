<?php
function login($email, $password)
{
    session_start();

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
        if ($clientes[$cont]['email'] === $email) {
            if ($clientes[$cont]['password'] === $password) {
                $_SESSION["usuario"] = $email;
                if (isset($_SESSION["error"])){
                    unset($_SESSION['error']);
                }
                $existe = true;
            } else {
                $mensaje = "Password incorrect";
            }
        }
        $cont++;
    }

    if (!$existe) {
        //Se crea una variable $error = [];
        $_SESSION["error"] = ["mensaje" => $mensaje];
        //header redirige al usuario que si ha habido un error vuelva al apartado de index para que vuelva a rellenar el login.
        header("location: ./index.php");
        exit();
    } else {
        header("location: ./panelControl.php");
        exit();
    }
}

//Si no existe le asignamos un valor vacio.
$user = $_POST["user"] ?? "";
$password = $_POST["contra"] ?? "";
//Si alguno de estios valores no existe le asignamos un valor vacio.
if ($user == "" || $password == "") {
    header("location: ./index.php");
    exit();
} else {
    login($user, $password);
}

?>
