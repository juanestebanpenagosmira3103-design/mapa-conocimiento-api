<?php
declare(strict_types=1);
require_once __DIR__ . '/../modelos/Docente.php';

interface IRepositorioDocente {
    public function listar(string $buscar = ''): array;
}

class RepositorioDocenteMariaDB implements IRepositorioDocente {
    public function __construct(private PDO $pdo) {}

    public function listar(string $buscar = ''): array {
        // Hacemos un LEFT JOIN para traer el nombre de la línea de investigación
        $sql = "SELECT d.*, l.nombre as linea_nombre 
                FROM docente d 
                LEFT JOIN linea_investigacion l ON d.linea_investigacion_principal = l.id 
                WHERE d.activo = 1";
        
        if ($buscar !== '') {
            $sql .= " AND (d.nombres LIKE ? OR d.apellidos LIKE ? OR CAST(d.cedula AS CHAR) LIKE ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["%$buscar%", "%$buscar%", "%$buscar%"]);
        } else {
            $stmt = $this->pdo->query($sql);
        }
        
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($f) => new Docente(
            (int)$f['cedula'], $f['nombres'], $f['apellidos'], $f['correo'], 
            $f['linea_investigacion_principal'] ? (int)$f['linea_investigacion_principal'] : null, 
            $f['linea_nombre']
        ), $filas);
    }
}