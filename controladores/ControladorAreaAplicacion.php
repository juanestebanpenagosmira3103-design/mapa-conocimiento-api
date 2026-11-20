<?php
declare(strict_types=1);
require_once __DIR__ . '/../servicios/ServicioAreaAplicacion.php';

class ControladorAreaAplicacion {
    public function __construct(private ServicioAreaAplicacion $servicio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        if ($metodo === 'GET') {
            $buscar = $_GET['buscar'] ?? '';
            $areas = $this->servicio->listar($buscar);
            echo json_encode(['tabla' => 'area_aplicacion', 'total' => count($areas), 'datos' => $areas]);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
        }
    }
}