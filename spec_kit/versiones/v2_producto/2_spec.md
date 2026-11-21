# Especificación — Versión 2: Llaves Foráneas y Maestro-Detalle

> **Versión 2** del desarrollo incremental.
> Punto de partida: La v1 ya funciona con el CRUD de `proyecto`.

## 1. Propósito de la v2
Agregar la tabla `producto` que depende de `proyecto` (maestro-detalle) y de `tipo_producto`. Implementar Procedimientos Almacenados en la base de datos y manejar los conflictos de integridad referencial devolviendo códigos HTTP 409.

## 2. Alcance
**Incluye:**
- Creación de las tablas `producto` y `tipo_producto`.
- El uso de `CALL sp_crear_producto` (procedimientos almacenados) en el repositorio.
- Desplegables dinámicos en el Frontend (el usuario elige el proyecto de una lista, no escribe el ID).
- Manejo del error 1452 de MariaDB como un 409 Conflict en la API.

**No incluye:**
- Seguridad ni login (v3).
- Las tablas puente o los catálogos extendidos (v3).

## 3. Requisitos funcionales
### RF1 — CRUD de Productos con FK
El formulario de producto debe tener un `<select>` cargado de la API para `proyecto_id` y otro para `tipo_producto_id`.

### RF2 — Procedimientos Almacenados
Las operaciones de escritura y lectura de productos usan `CALL sp_...` definidos en la base de datos.

### RF3 — Manejo del Conflicto (409)
Si se envía un `proyecto_id` que no existe, el repositorio atrapa la excepción de PDO y lanza un `InvalidArgumentException`. El controlador lo traduce a un código **409 Conflict**.

## 4. Criterios de aceptación
1. `GET /api/producto` devuelve la lista con el nombre del proyecto y del tipo (usando un JOIN o procedimiento).
2. Al crear un producto con un ID de proyecto falso, la API responde 409 (no 500).
3. El Frontend no permite escribir el ID del proyecto a mano; usa desplegables.

## 5. Definición de TERMINADA
Criterios en verde + Regresión de la v1 (el CRUD de proyectos sigue funcionando) + tag `v2`.