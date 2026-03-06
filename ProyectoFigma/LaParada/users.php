<?php

global $users_register;
$users_register = [];

function addUser($usuario,$email, $password){
    global $users_register;
    array_push($users_register,["Usuario"=>$usuario,"Email:"=> $email,"Password"=>$password]);
}

function getUsers(){
    global $users_register;
    return $users_register;
}
?>