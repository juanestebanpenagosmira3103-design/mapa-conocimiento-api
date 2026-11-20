<?php
declare(strict_types=1);

class Docente {
    public function __construct(
        public readonly int $cedula,
        public readonly string $nombres,
        public readonly string $apellidos,
        public readonly string $correo,
        public readonly ?int $linea_investigacion_principal,
        public readonly ?string $linea_nombre
    ) {}

    public function toArray(): array {
        return [
            'cedula' => $this->cedula,
            'nombres' => $this->nombres,
            'apellidos' => $this->apellidos,
            'correo' => $this->correo,
            'linea_investigacion_principal' => $this->linea_investigacion_principal,
            'linea_nombre' => $this->linea_nombre
        ];
    }
}