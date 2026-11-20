<?php
declare(strict_types=1);

class LineaInvestigacion {
    public function __construct(
        public readonly ?int $id,
        public readonly string $nombre,
        public readonly string $descripcion
    ) {}

    public function toArray(): array {
        return [
            'id' => $this->id, 
            'nombre' => $this->nombre, 
            'descripcion' => $this->descripcion
        ];
    }
}