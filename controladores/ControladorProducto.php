<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositorios/RepositorioProductoMariaDB.php';

class ControladorProducto {
    public function __construct(private RepositorioProductoMariaDB $repositorio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET') {
                $productos = $this->repositorio->listar();
                echo json_encode(['tabla' => 'producto', 'total' => count($productos), 'datos' => $productos]);
            } 
            elseif ($metodo === 'POST') {
                if (empty($body['titulo']) || empty($body['proyecto_id']) || empty($body['tipo_producto_id'])) {
                    http_response_code(422);
                    echo json_encode(['estado' => 422, 'mensaje' => 'Faltan campos obligatorios.']);
                    return;
                }
                
                $id = $this->repositorio->crear($body['titulo'], (int)$body['proyecto_id'], (int)$body['tipo_producto_id']);
                
                http_response_code(201);
                echo json_encode(['estado' => 201, 'mensaje' => 'Producto creado.', 'id' => $id]);
            } 
            else {
                http_response_code(405);
                echo json_encode(['estado' => 405, 'mensaje' => 'Método no permitido.']);
            }
        } catch (InvalidArgumentException $e) {
            // AQUI ATRAPAMOS EL ERROR DE INTEGRIDAD REFERENCIAL (Padre inexistente)
            http_response_code(409); 
            echo json_encode([
                'estado' => 409, 
                'mensaje' => 'Conflicto de integridad.', 
                'detalle' => $e->getMessage()
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['estado' => 500, 'mensaje' => 'Error interno.', 'detalle' => $e->getMessage()]);
        }
    }
}