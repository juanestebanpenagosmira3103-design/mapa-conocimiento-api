<?php
declare(strict_types=1);

class Usuario {
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $email,
        public readonly string $nombre_completo,
        public readonly ?string $rol
    ) {}

    public function toArray(): array {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'nombre_completo' => $this->nombre_completo,
            'rol' => $this->rol
        ];
    }
}