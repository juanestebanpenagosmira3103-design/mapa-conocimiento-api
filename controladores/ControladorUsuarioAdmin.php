<?php
declare(strict_types=1);
require_once __DIR__ . '/../servicios/ServicioUsuarioAdmin.php';

class ControladorUsuarioAdmin {
    public function __construct(private ServicioUsuarioAdmin $servicio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET') {
                $usuarios = $this->servicio->listar();
                echo json_encode(['tabla' => 'usuario', 'total' => count($usuarios), 'datos' => $usuarios]);
            } elseif ($metodo === 'POST') {
                if (empty($body['username']) || empty($body['password']) || empty($body['email'])) {
                    http_response_code(422);
                    echo json_encode(['estado' => 422, 'mensaje' => 'Faltan campos obligatorios.']);
                    return;
                }
                $nuevoId = $this->servicio->crear($body);
                http_response_code(201);
                echo json_encode(['estado' => 201, 'mensaje' => 'Usuario creado.', 'id' => $nuevoId]);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno', 'detalle' => $e->getMessage()]);
        }
    }
}