<?php
declare(strict_types=1);

require_once __DIR__ . '/jwt.php';

function verificarAutenticacion(): array {
    // Leemos la cabecera Authorization
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    
    // Si no está, intentamos con getallheaders
    if (empty($authHeader)) {
        $headers = array_change_key_case(getallheaders(), CASE_LOWER);
        $authHeader = $headers['authorization'] ?? '';
    }

    // Si no hay token, rechazamos con 401
    if (!str_starts_with($authHeader, 'Bearer ')) {
        http_response_code(401);
        echo json_encode(['estado' => 401, 'mensaje' => 'Token no proporcionado.']);
        exit;
    }

    $token = substr($authHeader, 7);
    $secreto = getenv('JWT_SECRET') ?: 'secreto_por_defecto';
    $datos = verificarToken($token, $secreto);

    // Si el token es inválido o expiró
    if (!$datos) {
        http_response_code(401);
        echo json_encode(['estado' => 401, 'mensaje' => 'Token inválido o expirado.']);
        exit;
    }

    return $datos; // Devuelve id, username y rol
}

function verificarRol(string $rolRequerido, array $usuario): void {
    // Si el rol no coincide, rechazamos con 403 (Prohibido)
    if ($usuario['rol'] !== $rolRequerido) {
        http_response_code(403);
        echo json_encode(['estado' => 403, 'mensaje' => 'No tiene permisos para realizar esta acción.']);
        exit;
    }
}