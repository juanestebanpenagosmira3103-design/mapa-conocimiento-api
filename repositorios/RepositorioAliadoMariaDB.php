<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/Aliado.php';

interface IRepositorioAliado {
    public function listar(string $buscar = ''): array;
}

class RepositorioAliadoMariaDB implements IRepositorioAliado {
    public function __construct(private PDO $pdo) {}

    public function listar(string $buscar = ''): array {
        if ($buscar !== '') {
            $stmt = $this->pdo->prepare("SELECT * FROM aliado WHERE activo = 1 AND (razon_social LIKE ? OR ciudad LIKE ? OR CAST(nit AS CHAR) LIKE ?)");
            $stmt->execute(["%$buscar%", "%$buscar%", "%$buscar%"]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM aliado WHERE activo = 1");
        }
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new Aliado(
            (int)$f['nit'], $f['razon_social'], $f['nombre_contacto'], 
            $f['correo'], $f['telefono'], $f['ciudad']
        ), $filas);
    }
}