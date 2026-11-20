<?php
declare(strict_types=1);
require_once __DIR__ . '/../servicios/ServicioAreaConocimiento.php';

class ControladorAreaConocimiento {
    public function __construct(private ServicioAreaConocimiento $servicio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        if ($metodo === 'GET') {
            $buscar = $_GET['buscar'] ?? '';
            $areas = $this->servicio->listar($buscar);
            echo json_encode(['tabla' => 'area_conocimiento', 'total' => count($areas), 'datos' => $areas]);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
        }
    }
}