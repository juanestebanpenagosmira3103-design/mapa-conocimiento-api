<?php
declare(strict_types=1);

interface IRepositorioProyectoLinea {
    public function listarPorProyecto(int $proyecto_id): array;
    public function agregar(int $linea_id, int $proyecto_id): bool;
    public function eliminar(int $linea_id, int $proyecto_id): bool;
}

class RepositorioProyectoLineaMariaDB implements IRepositorioProyectoLinea {
    public function __construct(private PDO $pdo) {}

    public function listarPorProyecto(int $proyecto_id): array {
        $stmt = $this->pdo->prepare("SELECT l.id, l.nombre, l.descripcion FROM proyecto_linea pl INNER JOIN linea_investigacion l ON pl.linea_investigacion = l.id WHERE pl.proyecto = ?");
        $stmt->execute([$proyecto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(int $linea_id, int $proyecto_id): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO proyecto_linea (linea_investigacion, proyecto) VALUES (?, ?)");
            $stmt->execute([$linea_id, $proyecto_id]);
            return true;
        } catch (PDOException $e) {
            return false; 
        }
    }

    public function eliminar(int $linea_id, int $proyecto_id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM proyecto_linea WHERE linea_investigacion = ? AND proyecto = ?");
        return $stmt->execute([$linea_id, $proyecto_id]);
    }
}