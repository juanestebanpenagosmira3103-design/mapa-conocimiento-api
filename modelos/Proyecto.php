<?php
declare(strict_types=1);

class Proyecto {
    public function __construct(
        public readonly ?int $id,
        public readonly string $titulo,
        public readonly string $resumen,
        public readonly float $presupuesto,
        public readonly string $tipo_financiacion,
        public readonly string $tipo_fondos,
        public readonly string $fecha_inicio,
        public readonly ?string $fecha_fin
    ) {}

    public function toArray(): array {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'resumen' => $this->resumen,
            'presupuesto' => $this->presupuesto,
            'tipo_financiacion' => $this->tipo_financiacion,
            'tipo_fondos' => $this->tipo_fondos,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin
        ];
    }
}