<?php
declare(strict_types=1);

interface IRepositorioAcProyecto {
    public function listarPorProyecto(int $proyecto_id): array;
    public function agregar(int $ac_id, int $proyecto_id): bool;
    public function eliminar(int $ac_id, int $proyecto_id): bool;
}

class RepositorioAcProyectoMariaDB implements IRepositorioAcProyecto {
    public function __construct(private PDO $pdo) {}

    public function listarPorProyecto(int $proyecto_id): array {
        $stmt = $this->pdo->prepare("SELECT a.id, a.gran_area, a.area, a.disciplina FROM ac_proyecto acp INNER JOIN area_conocimiento a ON acp.area_conocimiento = a.id WHERE acp.proyecto = ?");
        $stmt->execute([$proyecto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(int $ac_id, int $proyecto_id): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO ac_proyecto (area_conocimiento, proyecto) VALUES (?, ?)");
            $stmt->execute([$ac_id, $proyecto_id]);
            return true;
        } catch (PDOException $e) {
            return false; 
        }
    }

    public function eliminar(int $ac_id, int $proyecto_id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM ac_proyecto WHERE area_conocimiento = ? AND proyecto = ?");
        return $stmt->execute([$ac_id, $proyecto_id]);
    }
}