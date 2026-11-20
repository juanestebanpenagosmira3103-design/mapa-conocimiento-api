<?php
declare(strict_types=1);

class AreaConocimiento {
    public function __construct(
        public readonly int $id,
        public readonly string $gran_area,
        public readonly string $area,
        public readonly string $disciplina
    ) {}

    public function toArray(): array {
        return [
            'id' => $this->id,
            'gran_area' => $this->gran_area,
            'area' => $this->area,
            'disciplina' => $this->disciplina
        ];
    }
}