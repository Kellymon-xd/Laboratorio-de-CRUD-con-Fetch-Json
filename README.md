# CRUD Fetch PHP

**Universidad Tecnológica de Panamá**  
**Facultad de Ingeniería de Sistemas Computacionales**  
**Materia:** Desarrollo Web VII  
**Tema:** CRUD - API Fetch y MySQL –
(Guardar, Editar, Buscar) 

---

Proyecto de ejemplo CRUD con PHP, MySQL, Bootstrap y Fetch API.

![alt text](image.png)


## Estructura del proyecto

- `index.html` - Formulario de registro y búsqueda de productos.
- `script.js` - Lógica cliente con Fetch API y SweetAlert2.
- `registrar.php` - Endpoint principal que recibe `POST` con `Accion` y retorna JSON / HTML.
- `Modelo/conexion.php` - Clase `DB` con métodos `insertSeguro`, `updateSeguro`, `query`.
- `Modelo/Productos.php` - Clase `Producto` con métodos `guardar()`, `editar()`, `buscar()`, y validación.

## Requisitos cubiertos

- Lógica centralizada `Guardar / Modificar` con `switch` en `registrar.php`.
- Uso de `switch` en JavaScript para decidir acción (`Guardar` o `Modificar`).
- Clases `DB` y `Producto` implementadas correctamente.
- Validaciones en PHP y en cliente:
  - Campos obligatorios.
  - Precio/cantidad numéricos.
  - `codigo` único (si se provee) en servidor.
- Respuestas JSON estructuradas con `success`, `message`, `accion` y `errors`.
- Uso de Bootstrap para diseño y SweetAlert2 para mensajes.
- Arquitectura de carpetas limpia y clara (`Modelo/`).

## Cómo usar

1. Copia el proyecto a tu servidor local o carpeta de desarrollo.
2. Asegúrate de tener la base de datos `crud` y la tabla `productos`.
3. Abre `index.html` en el navegador o usa un servidor local.
4. El formulario envía los datos a `registrar.php` usando Fetch API.

## Operaciones soportadas

- `Listar` - carga la tabla con productos.
- `Obtener` - lee un producto para editar.
- `Guardar` - crea un producto nuevo.
- `Modificar` - actualiza un producto existente.
- `Eliminar` - borra un producto.

## Notas

- La aplicación usa `registrar.php` como punto de entrada único para todas las acciones.

## Ejemplos

![alt text](image-2.png)
![alt text](image-1.png)
![alt text](image-3.png)
![alt text](image-5.png)
![alt text](image-4.png)

---
Este laboratorio ha sido desarrollado por el estudiante de la Universidad Tecnológica de Panamá:

Nombres: Kelly Beitia
         ,Lionel Cordoba

Correo: kellysteffany10@gmail.com , ucordoba08@gmail.com

Curso: Desarrollo de Software VII

Instructor del Laboratorio: Ing. Irina Fong