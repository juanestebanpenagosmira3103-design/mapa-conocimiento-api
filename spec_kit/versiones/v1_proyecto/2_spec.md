# Especificación — Versión 1: La rebanada vertical

> **Versión 1** del desarrollo incremental.
> Rige la constitución del proyecto: [../../1_constitution.md](../../1_constitution.md).
> Punto de partida: proyecto desde cero.

## 1. Propósito de la v1
Construir el CRUD completo de la tabla `proyecto` (que no tiene llaves foráneas) demostrando que la arquitectura de 3 capas (Controlador -> Servicio -> Repositorio) funciona de punta a punta, junto con su pantalla correspondiente en el Frontend.

## 2. Alcance
**Incluye:**
- El CRUD (GET, POST, PUT, PATCH, DELETE) para la entidad `proyecto`.
- La pantalla de listado, creación y edición de proyectos.
- La separación estricta API/Frontend.
- El borrado lógico (`activo = 0`).

**No incluye (y es deliberado):**
- Tablas con llaves foráneas (llegan en la v2).
- Autenticación o JWT (llegan en la v3).

## 3. Requisitos funcionales
### RF1 — Listar (GET)
`GET /api/proyecto` devuelve un JSON con todos los proyectos donde `activo = 1`.

### RF2 — Crear (POST)
`POST /api/proyecto` recibe los datos y los inserta. Retorna el ID generado.

### RF3 — Actualizar (PUT/PATCH)
`PUT` exige todos los campos (devuelve 422 si falta uno). `PATCH` solo actualiza los enviados.

### RF4 — Eliminar (DELETE)
`DELETE /api/proyecto/{id}` hace un `UPDATE` poniendo `activo = 0`. No borra la fila.

## 4. Requisitos no funcionales
- **RNF1:** El Frontend no debe tener ningún `new PDO()`. Se comprueba apagando la API (la pantalla debe seguir en pie).
- **RNF2:** La conexión a la base de datos se hace usando PDO con sentencias preparadas (prevención de inyección SQL).

## 5. Criterios de aceptación
1. `GET /api/proyecto` responde 200 con el JSON de los proyectos.
2. El Frontend muestra la tabla con los datos consumidos de la API.
3. Se puede crear un proyecto desde la pantalla y aparece en el listado.
4. Un `PUT` sin el campo `titulo` responde 422.
5. Al hacer `DELETE`, el proyecto desaparece de la lista, pero sigue en la base de datos (con `activo = 0`).

## 6. Glosario mínimo
| Término | Significado |
|---|---|
| **Rebanada vertical** | Cortar el sistema de arriba a abajo para una sola entidad (Base de datos -> API -> Pantalla). |
| **PDO** | PHP Data Objects, la extensión para conectarse a bases de datos. |

## 7. Definición de TERMINADA
Los criterios pasan → commit + tag `v1` → recién entonces se escribe la spec de la v2.