<?php
declare(strict_types=1);
require_once __DIR__ . '/../servicios/ServicioDocente.php';

class ControladorDocente {
    public function __construct(private ServicioDocente $servicio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        if ($metodo === 'GET') {
            $buscar = $_GET['buscar'] ?? '';
            $docentes = $this->servicio->listar($buscar);
            echo json_encode(['tabla' => 'docente', 'total' => count($docentes), 'datos' => $docentes]);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
        }
    }
}