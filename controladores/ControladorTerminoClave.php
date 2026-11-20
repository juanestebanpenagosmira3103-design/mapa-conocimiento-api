<?php
declare(strict_types=1);
require_once __DIR__ . '/../servicios/ServicioTerminoClave.php';

class ControladorTerminoClave {
    public function __construct(private ServicioTerminoClave $servicio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        if ($metodo === 'GET') {
            $buscar = $_GET['buscar'] ?? '';
            $terminos = $this->servicio->listar($buscar);
            echo json_encode(['tabla' => 'termino_clave', 'total' => count($terminos), 'datos' => $terminos]);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
        }
    }
}