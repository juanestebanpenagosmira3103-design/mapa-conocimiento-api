<?php
declare(strict_types=1);
require_once __DIR__ . '/../servicios/ServicioAliado.php';

class ControladorAliado {
    public function __construct(private ServicioAliado $servicio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        if ($metodo === 'GET') {
            $buscar = $_GET['buscar'] ?? '';
            $aliados = $this->servicio->listar($buscar);
            echo json_encode(['tabla' => 'aliado', 'total' => count($aliados), 'datos' => $aliados]);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
        }
    }
}