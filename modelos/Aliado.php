<?php
declare(strict_types=1);

class Aliado {
    public function __construct(
        public readonly int $nit,
        public readonly string $razon_social,
        public readonly string $nombre_contacto,
        public readonly string $correo,
        public readonly string $telefono,
        public readonly string $ciudad
    ) {}

    public function toArray(): array {
        return [
            'nit' => $this->nit,
            'razon_social' => $this->razon_social,
            'nombre_contacto' => $this->nombre_contacto,
            'correo' => $this->correo,
            'telefono' => $this->telefono,
            'ciudad' => $this->ciudad
        ];
    }
}