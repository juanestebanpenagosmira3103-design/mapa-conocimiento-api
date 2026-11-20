<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioAliadoMariaDB.php';

class ServicioAliado {
    public function __construct(private IRepositorioAliado $repositorio) {}
    public function listar(string $buscar = ''): array {
        return array_map(fn($a) => $a->toArray(), $this->repositorio->listar($buscar));
    }
}