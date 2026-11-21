<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioPalabrasClaveMariaDB.php';

class ControladorPalabrasClave {
    public function __construct(private IRepositorioPalabrasClave $repositorio) {}

    public function manejar(string $metodo, array $body): void {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET' && isset($_GET['proyecto_id'])) {
                $terminos = $this->repositorio->listarPorProyecto((int)$_GET['proyecto_id']);
                echo json_encode(['total' => count($terminos), 'datos' => $terminos]);
            } elseif ($metodo === 'POST') {
                $exito = $this->repositorio->agregar($body['termino'], (int)$body['proyecto_id']);
                if ($exito) echo json_encode(['mensaje' => 'Palabra clave agregada.']);
                else { http_response_code(409); echo json_encode(['error' => 'Ya está asignada.']); }
            } elseif ($metodo === 'DELETE' && isset($_GET['proyecto_id']) && isset($_GET['termino'])) {
                $this->repositorio->eliminar($_GET['termino'], (int)$_GET['proyecto_id']);
                echo json_encode(['mensaje' => 'Palabra clave removida.']);
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno', 'detalle' => $e->getMessage()]);
        }
    }
}