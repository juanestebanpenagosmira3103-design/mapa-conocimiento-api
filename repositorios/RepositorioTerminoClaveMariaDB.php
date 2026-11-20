<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/TerminoClave.php';

interface IRepositorioTerminoClave {
    public function listar(string $buscar = ''): array;
}

class RepositorioTerminoClaveMariaDB implements IRepositorioTerminoClave {
    public function __construct(private PDO $pdo) {}

    public function listar(string $buscar = ''): array {
        if ($buscar !== '') {
            $stmt = $this->pdo->prepare("SELECT * FROM termino_clave WHERE activo = 1 AND (termino LIKE ? OR termino_ingles LIKE ?)");
            $stmt->execute(["%$buscar%", "%$buscar%"]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM termino_clave WHERE activo = 1");
        }
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new TerminoClave($f['termino'], $f['termino_ingles']), $filas);
    }
}