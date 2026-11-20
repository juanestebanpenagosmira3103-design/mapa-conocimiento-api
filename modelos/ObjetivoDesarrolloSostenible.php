<?php
declare(strict_types=1);

class ObjetivoDesarrolloSostenible {
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $categoria
    ) {}

    public function toArray(): array {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'categoria' => $this->categoria
        ];
    }
}