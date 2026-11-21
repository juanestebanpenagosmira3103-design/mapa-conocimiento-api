# Especificación — Versión 3: Seguridad y Consolidación del Sistema

> **Versión 3** del desarrollo incremental.
> Punto de partida: La v2 funciona con Proyectos y Productos.

## 1. Propósito de la v3
Implementar seguridad (JWT y Roles) para proteger las rutas de escritura, y expandir el sistema para gestionar el catálogo completo de las **21 tablas** del Módulo de Mapa de Conocimiento, unificando el diseño visual de toda la interfaz.

## 2. Alcance
**Incluye:**
- Endpoint `POST /api/login` que devuelve un JWT.
- Middleware de autenticación y autorización (solo el rol 'admin' escribe).
- Vistas y CRUDs para las tablas maestras (Docentes, Líneas, Áreas, Aliados, Términos, ODS).
- Vistas para las tablas puente mediante la página "Detalle del Proyecto" (Aliados, ODS, Áreas, Líneas, Términos, Docentes).
- Dashboard visual con tarjetas de resumen en el inicio.
- Nuevo diseño unificado (Login con fondo institucional, botones con iconos, tablas en tarjetas).

**No incluye:**
- Consultas multitabla complejas y despliegue en servidor (v4).

## 3. Requisitos funcionales
### RF1 — Autenticación JWT
El login recibe credenciales, las verifica con `password_verify` y genera un token firmado con HS256 que el Frontend guarda en la sesión.

### RF2 — Middleware de Seguridad
Las peticiones a la API (`POST`, `PUT`, `DELETE`) deben enviar el token en la cabecera `Authorization: Bearer <token>`. Si el rol no es `admin`, la API responde 403. Si no hay token, responde 401.

### RF3 — Las 21 Tablas Operables
El sistema debe permitir ver y gestionar los datos de las 21 tablas. Las tablas puente se gestionan desde la vista de Detalle del Proyecto correspondiente.

### RF4 — Diseño Unificado (Dashboard)
La pantalla principal debe mostrar un saludo al usuario, tarjetas con los totales (Proyectos, Productos, Docentes, Aliados) y la tabla de proyectos.

## 4. Requisitos no funcionales
- **RNF1 (Interfaz):** Todas las pantallas deben tener la misma barra de navegación con iconos de Bootstrap.
- **RNF2 (Seguridad):** Las contraseñas de los usuarios se guardan encriptadas usando `password_hash()`.

## 5. Criterios de aceptación
1. Sin token, una petición `POST` a la API responde 401.
2. Un usuario con rol `consulta` no puede crear ni editar; la API responde 403.
3. El menú de navegación se arma dinámicamente según el rol del usuario.
4. Desde el detalle de un proyecto se pueden agregar y ver Aliados, ODS, Áreas, Líneas, Términos y Docentes.
5. El Login se muestra con un fondo degradado verde y una tarjeta flotante.
6. El Dashboard muestra los totales reales de la base de datos.

## 6. Definición de TERMINADA
Regresión de la v1 y v2 + Criterios de la v3 en verde + tag `v3`.