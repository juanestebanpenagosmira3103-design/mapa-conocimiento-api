<?php
declare(strict_types=1);

require_once __DIR__ . '/../servicios/ServicioProyecto.php';

class ControladorProyecto {
    public function __construct(private IServicioProyecto $servicio) {}

    public function manejar(string $metodo, ?int $id, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            switch ($metodo) {
                case 'GET':
                    if ($id) {
                        echo json_encode($this->servicio->obtenerPorId($id)->toArray());
                    } else {
                        // CAPTURAMOS EL TÉRMINO DE BÚSQUEDA
                        $buscar = $_GET['buscar'] ?? '';
                        $proyectos = $this->servicio->listar($buscar);
                        
                        echo json_encode([
                            'tabla' => 'proyecto', 
                            'total' => count($proyectos), 
                            'datos' => $proyectos
                        ]);
                    }
                    break;

                case 'POST':
                    $this->validar($body, true);
                    $nuevoId = $this->servicio->crear($body);
                    http_response_code(201);
                    echo json_encode(['estado' => 201, 'mensaje' => 'Proyecto creado.', 'id' => $nuevoId]);
                    break;

                case 'PUT':
                case 'PATCH':
                    if (!$id) throw new Exception("Falta el ID");
                    $this->validar($body, $metodo === 'PUT');
                    $this->servicio->actualizar($id, $body);
                    echo json_encode(['estado' => 200, 'mensaje' => 'Proyecto actualizado.']);
                    break;

                case 'DELETE':
                    if (!$id) throw new Exception("Falta el ID");
                    $this->servicio->eliminar($id);
                    echo json_encode(['estado' => 200, 'mensaje' => 'Proyecto eliminado (lógicamente).']);
                    break;
            }
        } catch (NoEncontradoExcepcion $e) {
            http_response_code(404);
            echo json_encode(['estado' => 404, 'mensaje' => $e->getMessage()]);
        } catch (InvalidArgumentException $e) {
            http_response_code(422);
            echo json_encode(['estado' => 422, 'mensaje' => 'Datos inválidos.', 'errores' => [$e->getMessage()]]);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['estado' => 500, 'mensaje' => 'Error interno.', 'detalle' => $e->getMessage()]);
        }
    }

    private function validar(array $datos, bool $todosObligatorios): void {
        $campos = ['titulo', 'resumen', 'presupuesto', 'tipo_financiacion', 'tipo_fondos', 'fecha_inicio'];
        foreach ($campos as $campo) {
            if ($todosObligatorios && !array_key_exists($campo, $datos)) {
                throw new InvalidArgumentException("El campo $campo es obligatorio.");
            }
        }
    }
}