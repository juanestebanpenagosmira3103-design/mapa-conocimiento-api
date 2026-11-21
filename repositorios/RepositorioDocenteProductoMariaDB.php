<?php
declare(strict_types=1);

interface IRepositorioDocenteProducto {
    public function listarPorProducto(int $producto_id): array;
    public function agregar(int $docente_cedula, int $producto_id): bool;
    public function eliminar(int $docente_cedula, int $producto_id): bool;
}

class RepositorioDocenteProductoMariaDB implements IRepositorioDocenteProducto {
    public function __construct(private PDO $pdo) {}

    public function listarPorProducto(int $producto_id): array {
        $sql = "SELECT d.cedula, d.nombres, d.apellidos 
                FROM docente_producto dp 
                INNER JOIN docente d ON dp.docente = d.cedula 
                WHERE dp.producto = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$producto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(int $docente_cedula, int $producto_id): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO docente_producto (docente, producto) VALUES (?, ?)");
            $stmt->execute([$docente_cedula, $producto_id]);
            return true;
        } catch (PDOException $e) {
            return false; 
        }
    }

    public function eliminar(int $docente_cedula, int $producto_id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM docente_producto WHERE docente = ? AND producto = ?");
        return $stmt->execute([$docente_cedula, $producto_id]);
    }
}