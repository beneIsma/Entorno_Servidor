# README.md — Nuevos ejercicios de PHP (Formularios, Sesiones y POO)

> PHP 8.2.x
>> No hace falta CSS en estos ejercicios (En caso de no querer hacerlos).

---

## Ejercicio 1 — Inventario con sesión (CRUD mínimo)
- Crea una variable de persistencia (session) `inventory` con estructura `[{sku, name, price, stock}, ...]`.
- Muestra el inventario en una sección de HTML en forma de tabla.
- Crea un formulario **POST** para **añadir** productos (campos requeridos):
    - `id` (string único)
    - `name` (string)
    - `price` (number > 0)
    - `stock` (number ≥ 0)
- En cada fila:
    - Botón **Eliminar** que borre el producto por `sku`.
    - Formulario **Modificar precio** que actualice el `price` del producto.
- Validaciones:
    - `id` obligatorio y **único** (si existe, error y no crea nuevo producto).
    - `price` > 0, `stock` ≥ 0.
- Al final de la tabla, muestra **totales**: `totalUnits` y `inventoryValue = Sumatorio(price*stock)`.

## Ejercicio 2 — Biblioteca con clase Book (POO + sesión)
- Crea una base de datos persistente (session) `books`. Será un array de objetos.
- Crea una clase llamada `Book` con atributos:
    - `isbn`, `title`, `author`, `category`, `available` (bool)
- Crea dos métodos públicos:
    - `markAsUnavailable()` → pone `available = false` solo si estaba `true`.
    - `markAsAvailable()` → pone `available = true`.
- Muestra los libros en una sección HTML.
- Formularios **POST**:
    - **Añadir libro** (`isbn`, `title`, `author`, `category`).
    - **Prestar** / **Devolver** el libro en cuestión llamando a los métodos del objeto.
    - **Eliminar** por `isbn`.

## Ejercicio 3 — Gestor de alumnos (POO + sesión + filtros)
- Crea una base de datos persistente (session) `students`. Array inicialmente vacío.
- Crea una clase `User` con atributos:
    - `id`, `name`, `surname`, `email`, `course`, `active`
- Métodos públicos:
    - `fullName(): string`
    - `toggleActivity(): void` (si `active` es true pasa a false y viceversa)
    - `updateEmail(string $email): bool` (valida con `filter_var` y devuelve false si es inválido)
- Crea un formulario **POST** para **añadir** alumno:
    - `name`, `surname`, `email`, `course` (select con opciones **1,2,3,4,5** generadas con `for`).
    - Al crear el objeto `User`, `active` será **false** por defecto.
- En el listado de alumnos (HTML):
    - Formulario por alumno para **Activar/Desactivar** (llama `toggleActivity()`).
    - Formulario para **Editar email** (usa `updateEmail()`).

## Ejercicio 4 — Carrito de compra con sesión + cupones
- Crea `cart` en sesión con estructura `[{id, name, price, qty}, ...]`.
- Muestra el carrito en una sección HTML con:
    - Subtotal por línea (`price * qty`).
    - **IVA 21%** y **total final**.
- Formularios **POST**:
    - **Añadir** ítem (`name`, `price` > 0, `qty` ≥ 0).
    - **Editar cantidad** por línea (si `qty` = 0, eliminar línea).
    - **Eliminar** por `id`.
    - **Aplicar cupón** (`coupon`), acepta:
        - `SAVE10`: 10% si el total (antes de cupón) ≥ 50.
        - `FREESHIP`: marcar “Envío gratis” si el total ≥ 100.
- Validaciones: `name` obligatorio, `price` > 0, `qty` ≥ 0. Mensajes de error en `<ul><li>...</li></ul>` solo si hay errores.

## Ejercicio 5 — Tareas con prioridad (CRUD en sesión + edición en línea)
- Crea `tasks` en sesión con estructura `[{id, title, priority, done}, ...]` donde `priority es una de estas opciones {"LOW","MEDIUM","HIGH"}` y `done` es booleano.
- Formulario **POST** para **crear** tarea (`title` obligatorio, `priority` válida).
- En el listado:
    - Botón para cambiar `done`.
    - Select para **editar `priority`**.
    - Botón **Eliminar** por `id`.
- Mostrar contadores: pendientes / completadas.

## Ejercicio 6 — Perfil con sesión + sticky form + CSRF
- Crea `profile` en sesión: `{"firstName":"", "email":"", "theme":"light"}` si no existe.
- Formulario **POST** para editar:
    - `firstName` (obligatorio, mín 2 chars)
    - `email` (válido)
    - `theme` (`light`/`dark`)
- Validaciones con errores en `<ul><li>...</li></ul>` solo si hay.
- Tarjeta HTML mostrando el estado actual del perfil.

## Ejercicio 7 — Tickets de soporte (sesión + flujo de estados)
- Crea `tickets` en sesión: `[{id, title, priority, status, createdAt}, ...]`, con `priority que puede ser una de las siguientes opciones {"LOW","MEDIUM","HIGH"}` y `status puede ser {"OPEN","IN_PROGRESS","CLOSED"}`.
- Formulario **POST** para **crear** ticket (`title` obligatorio, `priority` válida).
- Muestra todos los tickets. En el listado deben de aparecer:
    - Botón **Siguiente estado** que avance `OPEN → IN_PROGRESS → CLOSED`.
    - Botón **Eliminar** por `id`.