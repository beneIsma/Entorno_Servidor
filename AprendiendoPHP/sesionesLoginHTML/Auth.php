<?php

class Auth{

    private Array $users;
    public function __construct(){
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        require_once "users.php";
        $this->users = getUsers();
    }
    //Con el this accederiamos a un atributo de la clase Auth sin el this,
    // intentaria acceder a un atributo que se encuentre fuera de la clase

    public function login($usuario, $password): array{
        $existe = false;
        $cont = 0;
        $_SESSION["mensaje"] = "Rellena todos los campos";
        while ($existe == false && $cont < count($this->users)) {
            if ($this->users[$cont]["usuario"] === $usuario) {
                if ($this->users[$cont]["password"] == $password) {
                    $_SESSION["mensaje"] = "Bienvenido " . $usuario;
                    $existe = true;
                    $_SESSION["user"] = $this->users[$cont]["usuario"];
                }
            }
            $cont++;
        } return ["status"=>$existe, "mensaje"=> $_SESSION["mensaje"]];
    }

    public function logout(){
        unset($_SESSION["user"]);
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            header("Location: ./index.php");
            exit();
        }
    }

    public function isLogged($usuario, $password): bool{
        $array = $this->login($usuario, $password);
        return $array["status"];
        //return isset($_SESSION["user"]);
    }
}