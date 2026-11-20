<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioDocenteMariaDB.php';

class ServicioDocente {
    public function __construct(private IRepositorioDocente $repositorio) {}
    public function listar(string $buscar = ''): array {
        return array_map(fn($d) => $d->toArray(), $this->repositorio->listar($buscar));
    }
}