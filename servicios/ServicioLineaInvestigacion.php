<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositorios/RepositorioLineaInvestigacionMariaDB.php';

interface IServicioLineaInvestigacion {
    public function listar(string $buscar = ''): array;
    public function crear(array $datos): int;
    public function actualizar(int $id, array $datos): void;
    public function eliminar(int $id): void;
}

class ServicioLineaInvestigacion implements IServicioLineaInvestigacion {
    public function __construct(private IRepositorioLineaInvestigacion $repositorio) {}

    public function listar(string $buscar = ''): array {
        return array_map(fn($l) => $l->toArray(), $this->repositorio->listar($buscar));
    }
    
    public function crear(array $datos): int { 
        return $this->repositorio->crear($datos); 
    }
    
    public function actualizar(int $id, array $datos): void { 
        $this->repositorio->actualizar($id, $datos); 
    }
    
    public function eliminar(int $id): void { 
        $this->repositorio->eliminar($id); 
    }
}