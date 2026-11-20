<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/ObjetivoDesarrolloSostenible.php';

interface IRepositorioObjetivoDesarrolloSostenible {
    public function listar(string $buscar = ''): array;
}

class RepositorioObjetivoDesarrolloSostenibleMariaDB implements IRepositorioObjetivoDesarrolloSostenible {
    public function __construct(private PDO $pdo) {}

    public function listar(string $buscar = ''): array {
        if ($buscar !== '') {
            $stmt = $this->pdo->prepare("SELECT * FROM objetivo_desarrollo_sostenible WHERE activo = 1 AND (nombre LIKE ? OR categoria LIKE ? OR CAST(id AS CHAR) LIKE ?)");
            $stmt->execute(["%$buscar%", "%$buscar%", "%$buscar%"]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM objetivo_desarrollo_sostenible WHERE activo = 1");
        }
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new ObjetivoDesarrolloSostenible((int)$f['id'], $f['nombre'], $f['categoria']), $filas);
    }
}