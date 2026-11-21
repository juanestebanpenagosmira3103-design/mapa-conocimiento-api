<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioAcProyectoMariaDB.php';

class ControladorAcProyecto {
    public function __construct(private IRepositorioAcProyecto $repositorio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET' && isset($_GET['proyecto_id'])) {
                $areas = $this->repositorio->listarPorProyecto((int)$_GET['proyecto_id']);
                echo json_encode(['total' => count($areas), 'datos' => $areas]);
            } elseif ($metodo === 'POST') {
                $exito = $this->repositorio->agregar((int)$body['ac_id'], (int)$body['proyecto_id']);
                if ($exito) echo json_encode(['mensaje' => 'Área agregada.']);
                else { http_response_code(409); echo json_encode(['error' => 'Ya está asignada.']); }
            } elseif ($metodo === 'DELETE' && isset($_GET['proyecto_id']) && isset($_GET['ac_id'])) {
                $this->repositorio->eliminar((int)$_GET['ac_id'], (int)$_GET['proyecto_id']);
                echo json_encode(['mensaje' => 'Área removida.']);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno', 'detalle' => $e->getMessage()]);
        }
    }
}