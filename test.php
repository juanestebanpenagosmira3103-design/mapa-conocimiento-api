<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$datos = json_encode(['titulo' => 'Libro de Prueba', 'proyecto_id' => 999, 'tipo_producto_id' => 1]);
$ch = curl_init('http://localhost:8117/api/producto');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $datos);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
echo curl_exec($ch); 
?>