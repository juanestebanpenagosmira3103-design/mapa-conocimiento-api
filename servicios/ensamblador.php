<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/cargar_env.php';
cargarEnv(__DIR__ . '/../.env');

// 1. Proyectos
require_once __DIR__ . '/../repositorios/RepositorioProyectoMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioProyecto.php';
require_once __DIR__ . '/../controladores/ControladorProyecto.php';

// 2. Productos
require_once __DIR__ . '/../repositorios/RepositorioProductoMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorProducto.php';

// 3. Login
require_once __DIR__ . '/../repositorios/RepositorioUsuarioMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorLogin.php';

// 4. Líneas de Investigación
require_once __DIR__ . '/../repositorios/RepositorioLineaInvestigacionMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioLineaInvestigacion.php';
require_once __DIR__ . '/../controladores/ControladorLineaInvestigacion.php';

// 5. Áreas de Conocimiento (NUEVO)
require_once __DIR__ . '/../repositorios/RepositorioAreaConocimientoMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioAreaConocimiento.php';
require_once __DIR__ . '/../controladores/ControladorAreaConocimiento.php';

// Conexión PDO
$dsn = getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=mapa_conocimiento';
$usuario = getenv('DB_USUARIO') ?: 'root';
$clave = getenv('DB_CLAVE') ?: '';

try {
    $pdo = new PDO($dsn, $usuario, $clave, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión a la base de datos.']);
    exit;
}

// Cableado (Instanciación)
$repoProyecto = new RepositorioProyectoMariaDB($pdo);
$servProyecto = new ServicioProyecto($repoProyecto);
$ctrlProyecto = new ControladorProyecto($servProyecto);

$repoProducto = new RepositorioProductoMariaDB($pdo);
$ctrlProducto = new ControladorProducto($repoProducto);

$repoUsuario = new RepositorioUsuarioMariaDB($pdo);
$ctrlLogin = new ControladorLogin($repoUsuario);

$repoLinea = new RepositorioLineaInvestigacionMariaDB($pdo);
$servLinea = new ServicioLineaInvestigacion($repoLinea);
$ctrlLinea = new ControladorLineaInvestigacion($servLinea);

// AQUÍ SE CREA $ctrlArea
$repoArea = new RepositorioAreaConocimientoMariaDB($pdo);
$servArea = new ServicioAreaConocimiento($repoArea);
$ctrlArea = new ControladorAreaConocimiento($servArea);

require_once __DIR__ . '/../repositorios/RepositorioObjetivoDesarrolloSostenibleMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioObjetivoDesarrolloSostenible.php';
require_once __DIR__ . '/../controladores/ControladorObjetivoDesarrolloSostenible.php';

$repoOds = new RepositorioObjetivoDesarrolloSostenibleMariaDB($pdo);
$servOds = new ServicioObjetivoDesarrolloSostenible($repoOds);
$ctrlOds = new ControladorObjetivoDesarrolloSostenible($servOds);

require_once __DIR__ . '/../repositorios/RepositorioAreaAplicacionMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioAreaAplicacion.php';
require_once __DIR__ . '/../controladores/ControladorAreaAplicacion.php';

$repoAreaAplicacion = new RepositorioAreaAplicacionMariaDB($pdo);
$servAreaAplicacion = new ServicioAreaAplicacion($repoAreaAplicacion);
$ctrlAreaAplicacion = new ControladorAreaAplicacion($servAreaAplicacion);

require_once __DIR__ . '/../repositorios/RepositorioTerminoClaveMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioTerminoClave.php';
require_once __DIR__ . '/../controladores/ControladorTerminoClave.php';

$repoTermino = new RepositorioTerminoClaveMariaDB($pdo);
$servTermino = new ServicioTerminoClave($repoTermino);
$ctrlTermino = new ControladorTerminoClave($servTermino);

require_once __DIR__ . '/../repositorios/RepositorioAliadoMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioAliado.php';
require_once __DIR__ . '/../controladores/ControladorAliado.php';

$repoAliado = new RepositorioAliadoMariaDB($pdo);
$servAliado = new ServicioAliado($repoAliado);
$ctrlAliado = new ControladorAliado($servAliado);

require_once __DIR__ . '/../repositorios/RepositorioDocenteMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioDocente.php';
require_once __DIR__ . '/../controladores/ControladorDocente.php';

$repoDocente = new RepositorioDocenteMariaDB($pdo);
$servDocente = new ServicioDocente($repoDocente);
$ctrlDocente = new ControladorDocente($servDocente);

require_once __DIR__ . '/../repositorios/RepositorioAliadoProyectoMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorAliadoProyecto.php';

$repoAliadoProyecto = new RepositorioAliadoProyectoMariaDB($pdo);
$ctrlAliadoProyecto = new ControladorAliadoProyecto($repoAliadoProyecto);

require_once __DIR__ . '/../repositorios/RepositorioOdsProyectoMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorOdsProyecto.php';

$repoOdsProyecto = new RepositorioOdsProyectoMariaDB($pdo);
$ctrlOdsProyecto = new ControladorOdsProyecto($repoOdsProyecto);

require_once __DIR__ . '/../repositorios/RepositorioAcProyectoMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorAcProyecto.php';

$repoAcProyecto = new RepositorioAcProyectoMariaDB($pdo);
$ctrlAcProyecto = new ControladorAcProyecto($repoAcProyecto);

require_once __DIR__ . '/../repositorios/RepositorioAaProyectoMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorAaProyecto.php';

$repoAaProyecto = new RepositorioAaProyectoMariaDB($pdo);
$ctrlAaProyecto = new ControladorAaProyecto($repoAaProyecto);

require_once __DIR__ . '/../repositorios/RepositorioProyectoLineaMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorProyectoLinea.php';

$repoProyectoLinea = new RepositorioProyectoLineaMariaDB($pdo);
$ctrlProyectoLinea = new ControladorProyectoLinea($repoProyectoLinea);

require_once __DIR__ . '/../repositorios/RepositorioPalabrasClaveMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorPalabrasClave.php';

$repoPalabrasClave = new RepositorioPalabrasClaveMariaDB($pdo);
$ctrlPalabrasClave = new ControladorPalabrasClave($repoPalabrasClave);

require_once __DIR__ . '/../repositorios/RepositorioDesarrollaMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorDesarrolla.php';

$repoDesarrolla = new RepositorioDesarrollaMariaDB($pdo);
$ctrlDesarrolla = new ControladorDesarrolla($repoDesarrolla);

require_once __DIR__ . '/../repositorios/RepositorioDocenteProductoMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorDocenteProducto.php';

$repoDocenteProducto = new RepositorioDocenteProductoMariaDB($pdo);
$ctrlDocenteProducto = new ControladorDocenteProducto($repoDocenteProducto);

require_once __DIR__ . '/../repositorios/RepositorioRolMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioRol.php';
require_once __DIR__ . '/../controladores/ControladorRol.php';

$repoRol = new RepositorioRolMariaDB($pdo);
$servRol = new ServicioRol($repoRol);
$ctrlRol = new ControladorRol($servRol);

require_once __DIR__ . '/../repositorios/RepositorioUsuarioAdminMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioUsuarioAdmin.php';
require_once __DIR__ . '/../controladores/ControladorUsuarioAdmin.php';

$repoUsuarioAdmin = new RepositorioUsuarioAdminMariaDB($pdo);
$servUsuarioAdmin = new ServicioUsuarioAdmin($repoUsuarioAdmin);
$ctrlUsuarioAdmin = new ControladorUsuarioAdmin($servUsuarioAdmin);