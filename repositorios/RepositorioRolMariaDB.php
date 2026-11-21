<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/Rol.php';

interface IRepositorioRol {
    public function listar(): array;
    public function crear(array $datos): int;
}

class RepositorioRolMariaDB implements IRepositorioRol {
    public function __construct(private PDO $pdo) {}

    public function listar(): array {
        $stmt = $this->pdo->query("SELECT * FROM rol WHERE activo = 1");
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new Rol((int)$f['id'], $f['nombre'], $f['descripcion']), $filas);
    }

    public function crear(array $d): int {
        $stmt = $this->pdo->prepare("INSERT INTO rol (nombre, descripcion) VALUES (?, ?)");
        $stmt->execute([$d['nombre'], $d['descripcion']]);
        return (int)$this->pdo->lastInsertId();
    }
}