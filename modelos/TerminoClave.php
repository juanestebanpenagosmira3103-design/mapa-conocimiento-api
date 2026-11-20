<?php
declare(strict_types=1);

class TerminoClave {
    public function __construct(
        public readonly string $termino,
        public readonly ?string $termino_ingles
    ) {}

    public function toArray(): array {
        return [
            'termino' => $this->termino,
            'termino_ingles' => $this->termino_ingles
        ];
    }
}