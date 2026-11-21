<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioDocenteProductoMariaDB.php';

class ControladorDocenteProducto {
    public function __construct(private IRepositorioDocenteProducto $repositorio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET' && isset($_GET['producto_id'])) {
                $docentes = $this->repositorio->listarPorProducto((int)$_GET['producto_id']);
                echo json_encode(['total' => count($docentes), 'datos' => $docentes]);
            } elseif ($metodo === 'POST') {
                $exito = $this->repositorio->agregar((int)$body['docente_cedula'], (int)$body['producto_id']);
                if ($exito) echo json_encode(['mensaje' => 'Docente agregado como autor.']);
                else { http_response_code(409); echo json_encode(['error' => 'El docente ya es autor de este producto.']); }
            } elseif ($metodo === 'DELETE' && isset($_GET['producto_id']) && isset($_GET['docente_cedula'])) {
                $this->repositorio->eliminar((int)$_GET['docente_cedula'], (int)$_GET['producto_id']);
                echo json_encode(['mensaje' => 'Docente removido del producto.']);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno', 'detalle' => $e->getMessage()]);
        }
    }
}