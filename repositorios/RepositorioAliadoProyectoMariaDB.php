<?php
declare(strict_types=1);

interface IRepositorioAliadoProyecto {
    public function listarPorProyecto(int $proyecto_id): array;
    public function agregar(int $aliado_nit, int $proyecto_id): bool;
    public function eliminar(int $aliado_nit, int $proyecto_id): bool;
}

class RepositorioAliadoProyectoMariaDB implements IRepositorioAliadoProyecto {
    public function __construct(private PDO $pdo) {}

    public function listarPorProyecto(int $proyecto_id): array {
        // JOIN para traer el nombre del aliado
        $stmt = $this->pdo->prepare("SELECT a.nit, a.razon_social FROM aliado_proyecto ap INNER JOIN aliado a ON ap.aliado = a.nit WHERE ap.proyecto = ?");
        $stmt->execute([$proyecto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(int $aliado_nit, int $proyecto_id): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO aliado_proyecto (aliado, proyecto) VALUES (?, ?)");
            $stmt->execute([$aliado_nit, $proyecto_id]);
            return true;
        } catch (PDOException $e) {
            // Si intenta agregar el mismo aliado dos veces, da error por llave primaria duplicada
            return false; 
        }
    }

    public function eliminar(int $aliado_nit, int $proyecto_id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM aliado_proyecto WHERE aliado = ? AND proyecto = ?");
        return $stmt->execute([$aliado_nit, $proyecto_id]);
    }
}