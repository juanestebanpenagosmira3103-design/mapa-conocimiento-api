<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/LineaInvestigacion.php';

interface IRepositorioLineaInvestigacion {
    public function listar(string $buscar = ''): array;
    public function crear(array $datos): int;
    public function actualizar(int $id, array $datos): void;
    public function eliminar(int $id): void;
}

class RepositorioLineaInvestigacionMariaDB implements IRepositorioLineaInvestigacion {
    public function __construct(private PDO $pdo) {}

    public function listar(string $buscar = ''): array {
        if ($buscar !== '') {
            $stmt = $this->pdo->prepare("SELECT * FROM linea_investigacion WHERE activo = 1 AND (nombre LIKE ? OR CAST(id AS CHAR) LIKE ?)");
            $stmt->execute(["%$buscar%", "%$buscar%"]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM linea_investigacion WHERE activo = 1");
        }
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new LineaInvestigacion((int)$f['id'], $f['nombre'], $f['descripcion']), $filas);
    }

    public function crear(array $d): int {
        $stmt = $this->pdo->prepare("INSERT INTO linea_investigacion (nombre, descripcion) VALUES (?, ?)");
        $stmt->execute([$d['nombre'], $d['descripcion']]);
        return (int)$this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $d): void {
        $stmt = $this->pdo->prepare("UPDATE linea_investigacion SET nombre = ?, descripcion = ? WHERE id = ? AND activo = 1");
        $stmt->execute([$d['nombre'], $d['descripcion'], $id]);
    }

    public function eliminar(int $id): void {
        $stmt = $this->pdo->prepare("UPDATE linea_investigacion SET activo = 0 WHERE id = ?");
        $stmt->execute([$id]);
    }
}