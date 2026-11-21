<?php
declare(strict_types=1);
require_once __DIR__ . '/../servicios/ServicioRol.php';

class ControladorRol {
    public function __construct(private ServicioRol $servicio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET') {
                $roles = $this->servicio->listar();
                echo json_encode(['tabla' => 'rol', 'total' => count($roles), 'datos' => $roles]);
            } elseif ($metodo === 'POST') {
                if (empty($body['nombre'])) {
                    http_response_code(422);
                    echo json_encode(['estado' => 422, 'mensaje' => 'El nombre del rol es obligatorio.']);
                    return;
                }
                $nuevoId = $this->servicio->crear($body);
                http_response_code(201);
                echo json_encode(['estado' => 201, 'mensaje' => 'Rol creado.', 'id' => $nuevoId]);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno', 'detalle' => $e->getMessage()]);
        }
    }
}