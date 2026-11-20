<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/AreaConocimiento.php';

interface IRepositorioAreaConocimiento {
    public function listar(string $buscar = ''): array;
}

class RepositorioAreaConocimientoMariaDB implements IRepositorioAreaConocimiento {
    public function __construct(private PDO $pdo) {}

    public function listar(string $buscar = ''): array {
        if ($buscar !== '') {
            $stmt = $this->pdo->prepare("SELECT * FROM area_conocimiento WHERE activo = 1 AND (gran_area LIKE ? OR area LIKE ? OR disciplina LIKE ? OR CAST(id AS CHAR) LIKE ?)");
            $stmt->execute(["%$buscar%", "%$buscar%", "%$buscar%", "%$buscar%"]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM area_conocimiento WHERE activo = 1");
        }
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new AreaConocimiento((int)$f['id'], $f['gran_area'], $f['area'], $f['disciplina']), $filas);
    }
}