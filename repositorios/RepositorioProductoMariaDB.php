<?php
declare(strict_types=1);

class RepositorioProductoMariaDB {
    public function __construct(private PDO $pdo) {}

        public function listar(string $buscar = ''): array {
        try {
            $stmt = $this->pdo->prepare("CALL sp_listar_producto(?)");
            $stmt->execute([$buscar]);
            $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stmt->closeCursor(); 
            return $filas;
        } catch (PDOException $e) {
            throw new Exception("Error en la BD: " . $e->getMessage());
        }
    }

    public function listarTipos(): array {
        $stmt = $this->pdo->query("SELECT * FROM tipo_producto WHERE activo = 1");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear(string $titulo, int $proyecto_id, int $tipo_producto_id): int {
        try {
            $stmt = $this->pdo->prepare("CALL sp_crear_producto(?, ?, ?)");
            $stmt->execute([$titulo, $proyecto_id, $tipo_producto_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->closeCursor();
            return (int)$resultado['id'];
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1452) {
                throw new InvalidArgumentException("El proyecto o el tipo de producto no existen.");
            }
            throw $e;
        }
    }

    public function actualizar(int $id, string $titulo, int $proyecto_id, int $tipo_producto_id): int {
        $stmt = $this->pdo->prepare("CALL sp_actualizar_producto(?, ?, ?, ?)");
        $stmt->execute([$id, $titulo, $proyecto_id, $tipo_producto_id]);
        $stmt->closeCursor();
        return $stmt->rowCount();
    }

    public function eliminar(int $id): int {
        $stmt = $this->pdo->prepare("CALL sp_eliminar_producto(?)");
        $stmt->execute([$id]);
        $stmt->closeCursor();
        return $stmt->rowCount();
    }
}