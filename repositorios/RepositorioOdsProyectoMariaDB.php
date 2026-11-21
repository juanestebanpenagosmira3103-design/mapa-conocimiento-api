<?php
declare(strict_types=1);

interface IRepositorioOdsProyecto {
    public function listarPorProyecto(int $proyecto_id): array;
    public function agregar(int $ods_id, int $proyecto_id): bool;
    public function eliminar(int $ods_id, int $proyecto_id): bool;
}

class RepositorioOdsProyectoMariaDB implements IRepositorioOdsProyecto {
    public function __construct(private PDO $pdo) {}

    public function listarPorProyecto(int $proyecto_id): array {
        $stmt = $this->pdo->prepare("SELECT o.id, o.nombre, o.categoria FROM ods_proyecto op INNER JOIN objetivo_desarrollo_sostenible o ON op.ods = o.id WHERE op.proyecto = ?");
        $stmt->execute([$proyecto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(int $ods_id, int $proyecto_id): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO ods_proyecto (ods, proyecto) VALUES (?, ?)");
            $stmt->execute([$ods_id, $proyecto_id]);
            return true;
        } catch (PDOException $e) {
            return false; // Ya existe la relación
        }
    }

    public function eliminar(int $ods_id, int $proyecto_id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM ods_proyecto WHERE ods = ? AND proyecto = ?");
        return $stmt->execute([$ods_id, $proyecto_id]);
    }
}