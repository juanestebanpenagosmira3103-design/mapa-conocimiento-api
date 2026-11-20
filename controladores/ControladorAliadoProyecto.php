<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioAliadoProyectoMariaDB.php';

class ControladorAliadoProyecto {
    public function __construct(private IRepositorioAliadoProyecto $repositorio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET' && isset($_GET['proyecto_id'])) {
                $aliados = $this->repositorio->listarPorProyecto((int)$_GET['proyecto_id']);
                echo json_encode(['total' => count($aliados), 'datos' => $aliados]);
            } elseif ($metodo === 'POST') {
                $exito = $this->repositorio->agregar((int)$body['aliado_nit'], (int)$body['proyecto_id']);
                if ($exito) echo json_encode(['mensaje' => 'Aliado agregado al proyecto.']);
                else { http_response_code(409); echo json_encode(['error' => 'El aliado ya está asignado a este proyecto.']); }
            } elseif ($metodo === 'DELETE' && isset($_GET['proyecto_id']) && isset($_GET['aliado_nit'])) {
                $this->repositorio->eliminar((int)$_GET['aliado_nit'], (int)$_GET['proyecto_id']);
                echo json_encode(['mensaje' => 'Aliado removido del proyecto.']);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno', 'detalle' => $e->getMessage()]);
        }
    }
}