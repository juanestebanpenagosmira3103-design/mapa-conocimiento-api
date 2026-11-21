<?php
declare(strict_types=1);

interface IRepositorioAaProyecto {
    public function listarPorProyecto(int $proyecto_id): array;
    public function agregar(int $aa_id, int $proyecto_id): bool;
    public function eliminar(int $aa_id, int $proyecto_id): bool;
}

class RepositorioAaProyectoMariaDB implements IRepositorioAaProyecto {
    public function __construct(private PDO $pdo) {}

    public function listarPorProyecto(int $proyecto_id): array {
        $stmt = $this->pdo->prepare("SELECT a.id, a.nombre FROM aa_proyecto aap INNER JOIN area_aplicacion a ON aap.area_aplicacion = a.id WHERE aap.proyecto = ?");
        $stmt->execute([$proyecto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(int $aa_id, int $proyecto_id): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO aa_proyecto (area_aplicacion, proyecto) VALUES (?, ?)");
            $stmt->execute([$aa_id, $proyecto_id]);
            return true;
        } catch (PDOException $e) {
            return false; 
        }
    }

    public function eliminar(int $aa_id, int $proyecto_id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM aa_proyecto WHERE area_aplicacion = ? AND proyecto = ?");
        return $stmt->execute([$aa_id, $proyecto_id]);
    }
}