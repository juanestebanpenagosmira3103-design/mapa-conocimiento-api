<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioAreaConocimientoMariaDB.php';

class ServicioAreaConocimiento {
    public function __construct(private IRepositorioAreaConocimiento $repositorio) {}
    public function listar(string $buscar = ''): array {
        return array_map(fn($a) => $a->toArray(), $this->repositorio->listar($buscar));
    }
}