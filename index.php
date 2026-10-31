<?php
declare(strict_types=1);

// CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);

// REQUERIMOS EL MIDDLEWARE DE SEGURIDAD (NUEVA LÍNEA)
require_once __DIR__ . '/seguridad/middleware.php'; 

require_once __DIR__ . '/servicios/ensamblador.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$body = json_decode(file_get_contents('php://input'), true) ?? [];

// Enrutador básico
if (preg_match('/^\/api\/proyecto\/(\d+)$/', $ruta, $matches)) {
    // Rutas con ID: GET, PUT, PATCH, DELETE
    $ctrlProyecto->manejar($metodo, (int)$matches[1], $body);
} elseif ($ruta === '/api/proyecto') {
    // Rutas sin ID: GET, POST
    $ctrlProyecto->manejar($metodo, null, $body);
}
elseif ($ruta === '/api/producto') {
    // ESTA ES LA PROTECCIÓN QUE FALTABA
    if ($metodo === 'POST') {
        $usuario = verificarAutenticacion();
        verificarRol('admin', $usuario);
    }
    $ctrlProducto->manejar($metodo, $body);
} 
elseif ($ruta === '/api/tipo_producto') {
    if ($metodo === 'GET') {
        $tipos = $repoProducto->listarTipos();
        echo json_encode(['tabla' => 'tipo_producto', 'total' => count($tipos), 'datos' => $tipos]);
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
    }
} 
elseif ($ruta === '/api/login' && $metodo === 'POST') {
    $ctrlLogin->manejar($body);
}
else {
    http_response_code(404);
    echo json_encode(['error' => 'Ruta no encontrada']);
}