<?php
declare(strict_types=1);
require_once __DIR__ . '/../servicios/ServicioObjetivoDesarrolloSostenible.php';

class ControladorObjetivoDesarrolloSostenible {
    public function __construct(private ServicioObjetivoDesarrolloSostenible $servicio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        if ($metodo === 'GET') {
            $buscar = $_GET['buscar'] ?? '';
            $ods = $this->servicio->listar($buscar);
            echo json_encode(['tabla' => 'objetivo_desarrollo_sostenible', 'total' => count($ods), 'datos' => $ods]);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
        }
    }
}