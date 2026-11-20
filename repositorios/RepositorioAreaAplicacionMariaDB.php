<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/AreaAplicacion.php';

interface IRepositorioAreaAplicacion {
    public function listar(string $buscar = ''): array;
}

class RepositorioAreaAplicacionMariaDB implements IRepositorioAreaAplicacion {
    public function __construct(private PDO $pdo) {}

    public function listar(string $buscar = ''): array {
        if ($buscar !== '') {
            $stmt = $this->pdo->prepare("SELECT * FROM area_aplicacion WHERE activo = 1 AND (nombre LIKE ? OR CAST(id AS CHAR) LIKE ?)");
            $stmt->execute(["%$buscar%", "%$buscar%"]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM area_aplicacion WHERE activo = 1");
        }
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new AreaAplicacion((int)$f['id'], $f['nombre']), $filas);
    }
}