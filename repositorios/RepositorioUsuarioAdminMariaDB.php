<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/Usuario.php';

interface IRepositorioUsuarioAdmin {
    public function listar(): array;
    public function crear(array $datos, string $hash): int;
    public function asignarRol(int $usuario_id, int $rol_id): bool;
}

class RepositorioUsuarioAdminMariaDB implements IRepositorioUsuarioAdmin {
    public function __construct(private PDO $pdo) {}

    public function listar(): array {
        $sql = "SELECT u.id, u.username, u.email, u.nombre_completo, r.nombre as rol 
                FROM usuario u 
                LEFT JOIN rol_usuario ru ON u.id = ru.usuario_id 
                LEFT JOIN rol r ON ru.rol_id = r.id 
                WHERE u.activo = 1";
        $stmt = $this->pdo->query($sql);
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new Usuario(
            (int)$f['id'], $f['username'], $f['email'], $f['nombre_completo'], $f['rol']
        ), $filas);
    }

    public function crear(array $d, string $hash): int {
        $stmt = $this->pdo->prepare("INSERT INTO usuario (username, password, email, nombre_completo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$d['username'], $hash, $d['email'], $d['nombre_completo']]);
        return (int)$this->pdo->lastInsertId();
    }

    public function asignarRol(int $usuario_id, int $rol_id): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO rol_usuario (usuario_id, rol_id) VALUES (?, ?)");
            $stmt->execute([$usuario_id, $rol_id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}