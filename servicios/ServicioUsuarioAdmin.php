<?php
declare(strict_types=1);
require_once __DIR__ . '/../repositorios/RepositorioUsuarioAdminMariaDB.php';

class ServicioUsuarioAdmin {
    public function __construct(private IRepositorioUsuarioAdmin $repositorio) {}
    
    public function listar(): array {
        return array_map(fn($u) => $u->toArray(), $this->repositorio->listar());
    }
    
    public function crear(array $datos): int {
        // Aquí hasheamos la contraseña con la función de PHP
        $hash = password_hash($datos['password'], PASSWORD_DEFAULT);
        $nuevoId = $this->repositorio->crear($datos, $hash);
        
        if (isset($datos['rol_id'])) {
            $this->repositorio->asignarRol($nuevoId, (int)$datos['rol_id']);
        }
        return $nuevoId;
    }
}