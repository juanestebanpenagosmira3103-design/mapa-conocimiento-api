<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioDesarrollaMariaDB.php';

class ControladorDesarrolla {
    public function __construct(private IRepositorioDesarrolla $repositorio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET' && isset($_GET['proyecto_id'])) {
                $docentes = $this->repositorio->listarPorProyecto((int)$_GET['proyecto_id']);
                echo json_encode(['total' => count($docentes), 'datos' => $docentes]);
            } elseif ($metodo === 'POST') {
                $exito = $this->repositorio->agregar(
                    (int)$body['docente_cedula'], 
                    (int)$body['proyecto_id'], 
                    $body['rol'], 
                    $body['descripcion']
                );
                if ($exito) echo json_encode(['mensaje' => 'Docente agregado al proyecto.']);
                else { http_response_code(409); echo json_encode(['error' => 'El docente ya está asignado a este proyecto.']); }
            } elseif ($metodo === 'DELETE' && isset($_GET['proyecto_id']) && isset($_GET['docente_cedula'])) {
                $this->repositorio->eliminar((int)$_GET['docente_cedula'], (int)$_GET['proyecto_id']);
                echo json_encode(['mensaje' => 'Docente removido del proyecto.']);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno', 'detalle' => $e->getMessage()]);
        }
    }
}