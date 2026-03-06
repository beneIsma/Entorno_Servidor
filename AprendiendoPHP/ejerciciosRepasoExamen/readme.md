# Ejercicios
Resolver los siguientes ejercicios:

## Ejercicio 1
- Crea un formulario con inputs como nombre y grado. También un select para la edad donde se tienen que mostrar opciones del 1 al 100. Estas opciones se deben de ejecutar con un for en php.
- Utiliza el método POST para enviar los datos y muestra los datos enviados en una sección de HTML que debe de aparecer __solo__ cuando se envíen los datos.

## Ejercicio 2
Añade validaciones al ejercicio 1.
Reglas:
- nombre: debe de ser obligatorio (Muestra mensaje de error)
- edad: un número entre 1 y 100. (muestra error si la edad o la opción seleccionada es superior o inferior)

Estos errores deben de aparecer en una lista (cada li es un error encontrado):
```
<ul>
    <li></li> 
</ul>
```
La lista ul debe de aparecer solo cuando hayan errores.

## Ejercicio 3

- Crea una variable de persistencia (session) llamada productos. 
- Estos productos deben de aparecer en una sección de html. 
- Crea un formulario para añadir productos ([{nombre, precio, cantidad}, ...]). 
  - Los campos requeridos del formulario son:
    - nombre
    - precio
    - cantidad
- añadir un botón para eliminar el producto en cuestión.
- Añadir un formulario para modificar el precio de ese producto en cuestión.

## Ejercicio 4
- Crea una base de datos persistente (session). Será un array de objetos. la variable se llamará estudiantes.
- Crea una clase llamada Usuario. 
  - Esta clase debe de tener los siguientes atributos:
    - nombre
    - apellidos
    - email
    - curso
    - activo
  - Crea un método público que sea cambiarActividad(). Cambiará el estado de active a true __solo__ cuando el usuario no esté activo.
- Este array empieza vacío. Los usuarios deben de aparecer en una sección del HTML.
- crea un formulario que usaremos para añadir un alumno a la base de datos. Los campos del formulario son los siguientes:
  - nombre (input)
  - apellidos (input)
  - email (input)
  - curso (select que tenga de opciones 1, 2, 3, 4, 5). Estas opciones tienes que hacerlas con un for en php.
- Envía el formulario usando el método POST.
- Crea un objeto de tipo Usuario. El valor del atributo "activo" será false a la hora de crear un usuario.
- Cada alumno que aparece en la sección de html tendrá un formulario POST que cambiará el estado del estudiante. Modifica el estado del alumno en cuestión usando el método del objeto llamado cambiarActividad().