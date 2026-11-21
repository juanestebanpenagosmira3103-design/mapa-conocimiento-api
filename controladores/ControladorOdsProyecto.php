<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioOdsProyectoMariaDB.php';

class ControladorOdsProyecto {
    public function __construct(private IRepositorioOdsProyecto $repositorio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET' && isset($_GET['proyecto_id'])) {
                $ods = $this->repositorio->listarPorProyecto((int)$_GET['proyecto_id']);
                echo json_encode(['total' => count($ods), 'datos' => $ods]);
            } elseif ($metodo === 'POST') {
                $exito = $this->repositorio->agregar((int)$body['ods_id'], (int)$body['proyecto_id']);
                if ($exito) echo json_encode(['mensaje' => 'ODS agregado al proyecto.']);
                else { http_response_code(409); echo json_encode(['error' => 'El ODS ya está asignado a este proyecto.']); }
            } elseif ($metodo === 'DELETE' && isset($_GET['proyecto_id']) && isset($_GET['ods_id'])) {
                $this->repositorio->eliminar((int)$_GET['ods_id'], (int)$_GET['proyecto_id']);
                echo json_encode(['mensaje' => 'ODS removido del proyecto.']);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno', 'detalle' => $e->getMessage()]);
        }
    }
}