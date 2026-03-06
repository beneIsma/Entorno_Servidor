<?php
    $usuarios = array(
        ['user_name' => 'Isma',
        'password' => '1234',
        'rol' => 'admin',
        'isActive' => json_encode(true)],
        ['user_name' => 'Juan',
        'password' => '5678',
        'rol' => 'user',
        'isActive' => json_encode(false)],
        ['user_name' => 'Ana',
        'password' => 'abcd',
        'rol' => 'user',
        'isActive' => json_encode(true)],
        ['user_name' => 'Diana',
        'password' => 'abcd',
        'rol' => 'user',
        'isActive' => json_encode(true)]
    );
    $arrayUni = ['Acceso Total', 'Acceso limitado'];
    $array = array(
        ['userName' => 'Isma', 'password' => '1234'],
        ['userName' => 'Juan', 'password' => '5678'],
        ['userName' => 'Ana', 'password' => 'abce'],
        ['userName' => 'Diane', 'password' => 'abcd']
    );
    $existe = false;
    foreach ($usuarios as $usuario) {
        foreach ($array as $elementos) {
            if ($usuario['user_name'] == $elementos['userName'] && $usuario['password'] == $elementos['password'] && json_encode($usuario['isActive'])) {
                ?><p> <style>
                    p {
                        color: red;
                        background-color: blue;
                        padding: 20px;
                        margin: 20px;
                    }
                </style><?php echo 'El usuario ' . $usuario['user_name'] . ' si existe. Bienvenido ' .  $usuario['user_name'] . '--' . $usuario['rol'] . '.';?></p>  
                <?php
                if ($usuario['rol'] == 'admin') {
                        print_r('Tienes ' . $arrayUni[0]);
                        echo '<br>';
                } else {
                    print_r('Tienes ' . $arrayUni[1]);
                    echo '<br>';
                }
                
            } else if ($usuario['password'] != $elementos['password'] && $usuario['user_name'] == $elementos['userName']) {
               ?>
                <p style="color: red"><?php echo 'La contraseña del usuario ' . $usuario['user_name'] . ' es incorrecta.' . '<br>'?></p>;
                <?php
            }
        }
    }
    if (!$existe) {
        echo 'No existe.';
        }
?>