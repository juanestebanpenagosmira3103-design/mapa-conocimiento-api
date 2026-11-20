<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositorios/RepositorioProyectoMariaDB.php';

interface IServicioProyecto {
    public function listar(): array;
    public function obtenerPorId(int $id): Proyecto;
    public function crear(array $datos): int;
    public function actualizar(int $id, array $datos): void;
    public function eliminar(int $id): void;
}

class ServicioProyecto implements IServicioProyecto {
    public function __construct(private IRepositorioProyecto $repositorio) {}

    public function listar(string $buscar = ''): array {
        return array_map(fn($p) => $p->toArray(), $this->repositorio->listar($buscar));
    }

    public function obtenerPorId(int $id): Proyecto {
        $p = $this->repositorio->obtenerPorId($id);
        if (!$p) throw new NoEncontradoExcepcion("El proyecto no existe o fue retirado.");
        return $p;
    }

    public function crear(array $datos): int {
        return $this->repositorio->crear($datos);
    }

    public function actualizar(int $id, array $datos): void {
        $this->obtenerPorId($id); // Verifica que exista antes de actualizar
        $this->repositorio->actualizar($id, $datos);
    }

    public function eliminar(int $id): void {
        $this->obtenerPorId($id);
        $this->repositorio->eliminar($id);
    }
}