<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Proyecto.php';
require_once __DIR__ . '/../excepciones/NoEncontradoExcepcion.php';

interface IRepositorioProyecto {
    public function listar(string $buscar = ''): array;
    public function obtenerPorId(int $id): ?Proyecto;
    public function crear(array $datos): int;
    public function actualizar(int $id, array $datos): void;
    public function eliminar(int $id): void;
}

class RepositorioProyectoMariaDB implements IRepositorioProyecto {
    public function __construct(private PDO $pdo) {}

        public function listar(string $buscar = ''): array {
        if ($buscar !== '') {
            // Agregamos la búsqueda por ID (CAST(id AS CHAR) permite buscar el número como texto)
            $stmt = $this->pdo->prepare("SELECT * FROM proyecto WHERE activo = TRUE AND (titulo LIKE ? COLLATE utf8mb4_unicode_ci OR CAST(id AS CHAR) LIKE ? COLLATE utf8mb4_unicode_ci)");
            $stmt->execute(['%' . $buscar . '%', '%' . $buscar . '%']);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM proyecto WHERE activo = TRUE");
        }
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => $this->armar($f), $filas);
    }

    public function obtenerPorId(int $id): ?Proyecto {
        $stmt = $this->pdo->prepare("SELECT * FROM proyecto WHERE id = ? AND activo = TRUE");
        $stmt->execute([$id]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ? $this->armar($fila) : null;
    }

    public function crear(array $datos): int {
        $stmt = $this->pdo->prepare("INSERT INTO proyecto (titulo, resumen, presupuesto, tipo_financiacion, tipo_fondos, fecha_inicio, fecha_fin) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $datos['titulo'], $datos['resumen'], $datos['presupuesto'], 
            $datos['tipo_financiacion'], $datos['tipo_fondos'], 
            $datos['fecha_inicio'], $datos['fecha_fin'] ?? null
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $datos): void {
        $asignaciones = [];
        foreach (array_keys($datos) as $columna) {
            $asignaciones[] = "$columna = :$columna";
        }
        if (empty($asignaciones)) return;

        $sql = "UPDATE proyecto SET " . implode(', ', $asignaciones) . " WHERE id = :id AND activo = TRUE";
        $datos['id'] = $id;
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($datos);
    }

    public function eliminar(int $id): void {
        $stmt = $this->pdo->prepare("UPDATE proyecto SET activo = FALSE WHERE id = ?");
        $stmt->execute([$id]);
    }

    private function armar(array $fila): Proyecto {
        return new Proyecto(
            (int)$fila['id'], $fila['titulo'], $fila['resumen'], (float)$fila['presupuesto'],
            $fila['tipo_financiacion'], $fila['tipo_fondos'], $fila['fecha_inicio'], $fila['fecha_fin']
        );
    }
}