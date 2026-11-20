<?php
declare(strict_types=1);

require_once __DIR__ . '/../servicios/ServicioLineaInvestigacion.php';

class ControladorLineaInvestigacion {
    public function __construct(private IServicioLineaInvestigacion $servicio) {}

    public function manejar(string $metodo, ?int $id, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET') {
                if ($id) {
                    $lineas = $this->servicio->listar((string)$id);
                    echo json_encode($lineas[0] ?? []);
                } else {
                    $buscar = $_GET['buscar'] ?? '';
                    $lineas = $this->servicio->listar($buscar);
                    echo json_encode(['tabla' => 'linea_investigacion', 'total' => count($lineas), 'datos' => $lineas]);
                }
            } elseif ($metodo === 'POST') {
                $nuevoId = $this->servicio->crear($body);
                http_response_code(201);
                echo json_encode(['estado' => 201, 'mensaje' => 'Línea creada.', 'id' => $nuevoId]);
            } elseif (in_array($metodo, ['PUT', 'PATCH']) && $id) {
                $this->servicio->actualizar($id, $body);
                echo json_encode(['estado' => 200, 'mensaje' => 'Línea actualizada.']);
            } elseif ($metodo === 'DELETE' && $id) {
                $this->servicio->eliminar($id);
                echo json_encode(['estado' => 200, 'mensaje' => 'Línea eliminada (lógicamente).']);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['estado' => 500, 'mensaje' => 'Error interno.', 'detalle' => $e->getMessage()]);
        }
    }
}