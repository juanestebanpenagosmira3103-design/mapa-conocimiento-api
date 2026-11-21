<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioRolMariaDB.php';

class ServicioRol {
    public function __construct(private IRepositorioRol $repositorio) {}
    public function listar(): array {
        return array_map(fn($r) => $r->toArray(), $this->repositorio->listar());
    }
    public function crear(array $datos): int { 
        return $this->repositorio->crear($datos); 
    }
}