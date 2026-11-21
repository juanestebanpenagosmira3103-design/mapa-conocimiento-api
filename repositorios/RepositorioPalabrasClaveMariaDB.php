<?php
declare(strict_types=1);

interface IRepositorioPalabrasClave {
    public function listarPorProyecto(int $proyecto_id): array;
    public function agregar(string $termino, int $proyecto_id): bool;
    public function eliminar(string $termino, int $proyecto_id): bool;
}

class RepositorioPalabrasClaveMariaDB implements IRepositorioPalabrasClave {
    public function __construct(private PDO $pdo) {}

    public function listarPorProyecto(int $proyecto_id): array {
        $stmt = $this->pdo->prepare("SELECT t.termino, t.termino_ingles FROM palabras_clave pc INNER JOIN termino_clave t ON pc.termino_clave = t.termino WHERE pc.proyecto = ?");
        $stmt->execute([$proyecto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(string $termino, int $proyecto_id): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO palabras_clave (termino_clave, proyecto) VALUES (?, ?)");
            $stmt->execute([$termino, $proyecto_id]);
            return true;
        } catch (PDOException $e) {
            return false; 
        }
    }

    public function eliminar(string $termino, int $proyecto_id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM palabras_clave WHERE termino_clave = ? AND proyecto = ?");
        return $stmt->execute([$termino, $proyecto_id]);
    }
}