<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/cargar_env.php';
cargarEnv(__DIR__ . '/../.env');

require_once __DIR__ . '/../repositorios/RepositorioProyectoMariaDB.php';
require_once __DIR__ . '/../servicios/ServicioProyecto.php';
require_once __DIR__ . '/../controladores/ControladorProyecto.php';

// Configuración de la conexión PDO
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

// Cableado de las capas
$repoProyecto = new RepositorioProyectoMariaDB($pdo);
$servProyecto = new ServicioProyecto($repoProyecto);
$ctrlProyecto = new ControladorProyecto($servProyecto);


require_once __DIR__ . '/../repositorios/RepositorioProductoMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorProducto.php';

$repoProducto = new RepositorioProductoMariaDB($pdo);
$ctrlProducto = new ControladorProducto($repoProducto);


require_once __DIR__ . '/../repositorios/RepositorioUsuarioMariaDB.php';
require_once __DIR__ . '/../controladores/ControladorLogin.php';

$repoUsuario = new RepositorioUsuarioMariaDB($pdo);
$ctrlLogin = new ControladorLogin($repoUsuario);