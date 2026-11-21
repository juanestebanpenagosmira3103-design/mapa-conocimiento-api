<?php
declare(strict_types=1);

// CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);

require_once __DIR__ . '/seguridad/middleware.php'; 
require_once __DIR__ . '/servicios/ensamblador.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$body = json_decode(file_get_contents('php://input'), true) ?? [];

// Enrutador
if (preg_match('/^\/api\/proyecto\/(\d+)$/', $ruta, $matches)) {
    $ctrlProyecto->manejar($metodo, (int)$matches[1], $body);
} elseif ($ruta === '/api/proyecto') {
    $ctrlProyecto->manejar($metodo, null, $body);
} 
elseif (preg_match('/^\/api\/producto\/(\d+)$/', $ruta, $matches)) {
    $usuario = verificarAutenticacion();
    verificarRol('admin', $usuario);
    $ctrlProducto->manejar($metodo, (int)$matches[1], $body);
} elseif ($ruta === '/api/producto') {
    if ($metodo === 'POST') {
        $usuario = verificarAutenticacion();
        verificarRol('admin', $usuario);
    }
    $ctrlProducto->manejar($metodo, null, $body);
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
elseif (preg_match('/^\/api\/linea_investigacion\/(\d+)$/', $ruta, $matches)) {
    $ctrlLinea->manejar($metodo, (int)$matches[1], $body);
} elseif ($ruta === '/api/linea_investigacion') {
    $ctrlLinea->manejar($metodo, null, $body);
} 
elseif ($ruta === '/api/area_conocimiento') {
    $ctrlArea->manejar($metodo, $body);
}
elseif ($ruta === '/api/objetivo_desarrollo_sostenible') {
    $ctrlOds->manejar($metodo, $body);
}
elseif ($ruta === '/api/area_aplicacion') {
    $ctrlAreaAplicacion->manejar($metodo, $body);
}
elseif ($ruta === '/api/termino_clave') {
    $ctrlTermino->manejar($metodo, $body);
}
elseif ($ruta === '/api/aliado') {
    $ctrlAliado->manejar($metodo, $body);
}
elseif ($ruta === '/api/docente') {
    $ctrlDocente->manejar($metodo, $body);
}
elseif ($ruta === '/api/aliado_proyecto') {
    $ctrlAliadoProyecto->manejar($metodo, $body);
}
elseif ($ruta === '/api/ods_proyecto') {
    $ctrlOdsProyecto->manejar($metodo, $body);
}
elseif ($ruta === '/api/ac_proyecto') {
    $ctrlAcProyecto->manejar($metodo, $body);
}
elseif ($ruta === '/api/aa_proyecto') {
    $ctrlAaProyecto->manejar($metodo, $body);
}
elseif ($ruta === '/api/proyecto_linea') {
    $ctrlProyectoLinea->manejar($metodo, $body);
}
elseif ($ruta === '/api/palabras_clave') {
    $ctrlPalabrasClave->manejar($metodo, $body);
}
elseif ($ruta === '/api/desarrolla') {
    $ctrlDesarrolla->manejar($metodo, $body);
}
elseif ($ruta === '/api/docente_producto') {
    $ctrlDocenteProducto->manejar($metodo, $body);
}
elseif ($ruta === '/api/rol') {
    $ctrlRol->manejar($metodo, $body);
}
elseif ($ruta === '/api/usuario') {
    $usuario = verificarAutenticacion();
    verificarRol('admin', $usuario); // Solo admin puede gestionar usuarios
    $ctrlUsuarioAdmin->manejar($metodo, $body);
}
else {
    http_response_code(404);
    echo json_encode(['error' => 'Ruta no encontrada']);
}