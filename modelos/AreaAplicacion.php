<?php
declare(strict_types=1);

class AreaAplicacion {
    public function __construct(
        public readonly int $id,
        public readonly string $nombre
    ) {}

    public function toArray(): array {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre
        ];
    }
}