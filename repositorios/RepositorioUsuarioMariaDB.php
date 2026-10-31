<?php
declare(strict_types=1);

class RepositorioUsuarioMariaDB {
    public function __construct(private PDO $pdo) {}

    public function obtenerPorUsername(string $username): ?array {
        // Traemos el usuario y hacemos un JOIN para saber su rol
        $sql = "SELECT u.*, r.nombre as rol 
                FROM usuario u 
                INNER JOIN rol_usuario ru ON u.id = ru.usuario_id 
                INNER JOIN rol r ON ru.rol_id = r.id 
                WHERE u.username = ? AND u.activo = 1 AND r.activo = 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$username]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $usuario ?: null;
    }
}