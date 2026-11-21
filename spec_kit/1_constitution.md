# Constitución del Proyecto — Mapa de Conocimiento

> Las reglas que **no** cambian de una versión a otra. Cuando una decisión choca con un artículo, gana el artículo.

## Artículo 1 — Stack y Separación de Procesos
El sistema se construye en **PHP 8.2 puro** (sin frameworks, sin Composer) sobre **MariaDB**. El Frontend y la API son dos proyectos independientes. El Frontend (puerto 8116) tiene prohibido conectarse a la base de datos; se comunica únicamente con la API (puerto 8117) por HTTP usando cURL.

## Artículo 2 — Arquitectura de 3 Capas
La API se divide estrictamente en: Controlador (HTTP) -> Servicio (Negocio) -> Repositorio (Datos). La comunicación entre capas se hace a través de **Interfaces nativas de PHP**. El único archivo que instancia clases concretas es el `ensamblador.php`.

## Artículo 3 — Persistencia y Borrado Lógico
Ningún registro se elimina físicamente de la base de datos. Se utiliza una columna `activo` (1 = activo, 0 = eliminado). Todos los listados filtran `WHERE activo = 1`.

## Artículo 4 — Seguridad y Secretos
Cero credenciales o secretos quemados en el código. La cadena de conexión (DSN) y el `JWT_SECRET` se leen de un archivo `.env` mediante `getenv()`. Las contraseñas se encriptan con `password_hash()`.

## Artículo 5 — Contratos HTTP
Los errores de llave foránea (integridad referencial) se capturan en el repositorio y se traducen en la API como un **Error 409 (Conflict)**, nunca como un 500. Los cuerpos de respuesta son siempre JSON con la estructura documentada.