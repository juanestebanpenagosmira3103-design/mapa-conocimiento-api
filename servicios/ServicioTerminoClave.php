<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioTerminoClaveMariaDB.php';

class ServicioTerminoClave {
    public function __construct(private IRepositorioTerminoClave $repositorio) {}
    public function listar(string $buscar = ''): array {
        return array_map(fn($t) => $t->toArray(), $this->repositorio->listar($buscar));
    }
}