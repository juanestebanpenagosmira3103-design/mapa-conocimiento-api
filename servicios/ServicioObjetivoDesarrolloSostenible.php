<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioObjetivoDesarrolloSostenibleMariaDB.php';

class ServicioObjetivoDesarrolloSostenible {
    public function __construct(private IRepositorioObjetivoDesarrolloSostenible $repositorio) {}
    public function listar(string $buscar = ''): array {
        return array_map(fn($o) => $o->toArray(), $this->repositorio->listar($buscar));
    }
}