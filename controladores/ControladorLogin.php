<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositorios/RepositorioUsuarioMariaDB.php';
require_once __DIR__ . '/../seguridad/jwt.php';

class ControladorLogin {
    public function __construct(private RepositorioUsuarioMariaDB $repositorio) {}

    public function manejar(array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        
        $username = $body['username'] ?? '';
        $password = $body['password'] ?? '';

        if (empty($username) || empty($password)) {
            http_response_code(422);
            echo json_encode(['estado' => 422, 'mensaje' => 'Faltan usuario o contraseña.']);
            return;
        }

        $usuario = $this->repositorio->obtenerPorUsername($username);

        // password_verify compara el texto plano con el hash de la BD
        if (!$usuario || !password_verify($password, $usuario['password'])) {
            http_response_code(401); // 401 Unauthorized
            echo json_encode(['estado' => 401, 'mensaje' => 'Credenciales inválidas.']);
            return;
        }

        // Si es válido, firmamos el token JWT
        $secreto = getenv('JWT_SECRET') ?: 'secreto_por_defecto';
        
        $payload = [
            'id' => $usuario['id'],
            'username' => $usuario['username'],
            'rol' => $usuario['rol']
        ];

        $token = firmarToken($payload, $secreto);

        echo json_encode([
            'estado' => 200,
            'mensaje' => 'Login exitoso',
            'token' => $token,
            'usuario' => [
                'nombre' => $usuario['nombre_completo'],
                'rol' => $usuario['rol']
            ]
        ]);
    }
}