# Ejercicio

Simulemos un sistema de login. Vamos a construir un flujo de autenticación de un usuario.
La estructura de nuestro proyecto será:

1. index.php
2. login.php (Solo es el formulario de login y lo meteremos dentro de index.php).
2. Auth.php (Esto es una clase llamada Auth y la usaremos para hacer login).
3. panel.php (Panel de control donde solo podremos acceder si el usuario está autenticado).
4. users.php (Array donde tendremos los usuarios. Solo estará aquí el array).

En index.php introduciremos el login.php (El formulario de inicio de sesión). En este archivo solo podremos acceder si
el usuario no se ha identificado.

En login.php __SOLO__ tendremos el html del formulario de inicio de sesión.

Auth.php tendrá una clase llamada Auth. Este tendrá un constructor, donde iniciaremos session_start().
También tendrá los siguientes métodos:

- constructor: iniciamos session_start() y asignaremos a un atributo el array de usuarios del archivo users.php.
- try_login(email, password) -> Aquí lo que haremos será comprobar si un usuario puede iniciar sesión o no.
- logout() -> Cierra sesión de un usuario (Cuando esté en el panel de control).
- isLogged(): boolean -> Retorna un true/false si el usuario está identificado o no.

A panel.php solo accederemos si el usuario está identificado o no. tendremos un texto (Cualquiera) para saber que
estamos en esta página y un botón para cerrar sesión.