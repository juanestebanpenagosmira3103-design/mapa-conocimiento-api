<?php
declare(strict_types=1);

interface IRepositorioDesarrolla {
    public function listarPorProyecto(int $proyecto_id): array;
    public function agregar(int $docente_cedula, int $proyecto_id, string $rol, string $descripcion): bool;
    public function eliminar(int $docente_cedula, int $proyecto_id): bool;
}

class RepositorioDesarrollaMariaDB implements IRepositorioDesarrolla {
    public function __construct(private PDO $pdo) {}

    public function listarPorProyecto(int $proyecto_id): array {
        $sql = "SELECT d.cedula, d.nombres, d.apellidos, dr.rol, dr.descripcion 
                FROM desarrolla dr 
                INNER JOIN docente d ON dr.docente = d.cedula 
                WHERE dr.proyecto = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$proyecto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(int $docente_cedula, int $proyecto_id, string $rol, string $descripcion): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO desarrolla (docente, proyecto, rol, descripcion) VALUES (?, ?, ?, ?)");
            $stmt->execute([$docente_cedula, $proyecto_id, $rol, $descripcion]);
            return true;
        } catch (PDOException $e) {
            return false; 
        }
    }

    public function eliminar(int $docente_cedula, int $proyecto_id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM desarrolla WHERE docente = ? AND proyecto = ?");
        return $stmt->execute([$docente_cedula, $proyecto_id]);
    }
}