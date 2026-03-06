<?php
session_start();
include_once ("users.php");
class Autentificar{

    private array $users;
    public function __construct(){

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if (isset($_SESSION["email"]) || isset($_SESSION["user"]) && isset($_SESSION["password"])){
                $this->users = getUsers($_SESSION["user"],$_SESSION["email"], $_SESSION["password"]);
            }else{
                $this->users = [];
            }
        }

    }

    function login($user_email, $password){
        $existe = false;
        $cont = 0;
        $_SESSION["mensaje"] = "Introduce correctamente los datos";
        while(!$existe && $cont < count($this->users)){
            if($this->users[$cont]["Email"] == $user_email || $this->users[$cont]["Usuario"] == $user_email){
                if($this->users[$cont]["Password"] == $password){
                    $existe = true;
                    $_SESSION["user"] = $this->users[$cont]["Usuario"];
                    $_SESSION["mensaje"] = "Bienvenido a La Parada " . $_SESSION["user"];
                }
            }
            $cont++;
        } return ["status"=>$existe, "mensaje"=> $_SESSION["mensaje"]];
    }

    function logout(){

    }
    function isLoggedIn($user_email, $password) : bool{
        $array = $this->login($user_email,$password);
        return $array["status"];
    }

}