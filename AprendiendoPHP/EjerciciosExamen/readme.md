Ejercicio 1 
Una organización local realiza talleres gratuitos y quiere registrar a los asistentes
mediante un formulario web.
Crea un formulario en el que el usuario introduzca su nombre, correo electrónico y
seleccione el taller al que desea asistir (por ejemplo: “Fotografía”, “Programación”, “Cocina”).
Los talleres deben mostrarse dentro de un elemento <select> y generarse
dinámicamente con un for o foreach desde un array definido en PHP.
Al enviar el formulario por método POST:
- Si los datos son válidos, muestra un mensaje de confirmación con los datos
  enviados.
- Si hay errores (por ejemplo, nombre vacío), muestra los errores en una lista
  dentro de un <ul>.
- El bloque con los datos o errores solo debe mostrarse cuando el formulario se
  envíe. 

Ejercicio 2
Una web quiere mostrar cuántas veces un usuario ha visitado su página principal.
Usa una variable de sesión llamada visits para contar cuántas veces el usuario ha
recargado la página. Si es la primera visita, el contador debe iniciar en 1. Recuerda que esta
variable debe de ser persistente.
Cada vez que el usuario recargue la página, el contador debe aumentar en 1.
Muestra en pantalla el número de visitas y un botón “Reiniciar contador” que, al
pulsarse, borre la variable de sesión y reinicie el conteo a cero. La sección que muestre este
contador debe de tener “algo” de estilo.

Ejercicio 3
Crea un pequeño sistema que permita al usuario guardar los libros que ha leído,
usando sesiones y funciones.
El sistema debe tener:
- Un formulario para añadir libros con los campos: title, author, pages.
- Una sesión library que guarde un array de libros con esos datos.
- Cada libro tendrá un botón Eliminar que borre solo ese registro.
- Implementa una función calculateTotalPages(array $library): int que calcule el
  número total de páginas leídas.
  Muestra los libros y valores en HTML. Recuerda crear el formulario que usarás para
  añadir libros.

Ejercicio 4
Vas a desarrollar la base de un pequeño portal de usuarios con autenticación y gestión
de estado, sin base de datos.
Crea una clase Account con los siguientes atributos:
- username
- email
- password
- active (por defecto false)
- Y los métodos:
- activate(): activa la cuenta solo si active es false.
- verifyPassword($input): devuelve true si la contraseña coincide.
1. Crea un formulario para registrar usuarios (nombre, email, contraseña).
2. Guarda los objetos de tipo Account en una sesión accounts.
3. Cada usuario nuevo empieza con active = false
4. Muestra los usuarios en el HTML. En la lista de usuarios:
   a. Muestra todos los registrados con su estado (Activo/Inactivo).
   b. Añade un botón para activar la cuenta (llamando al método activate()). Este
   botón sólo estará visible (solo debe de aparecer) si el usuario en cuestión no
   está activo