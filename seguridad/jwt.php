<?php
declare(strict_types=1);

function base64UrlCodificar(string $texto): string {
    return rtrim(strtr(base64_encode($texto), '+/', '-_'), '=');
}

function base64UrlDecodificar(string $texto): string {
    return base64_decode(strtr($texto, '-_', '+/'));
}

function firmarToken(array $datos, string $secreto, int $minutos = 60): string {
    $cabecera = ['alg' => 'HS256', 'typ' => 'JWT'];
    $datos['exp'] = time() + $minutos * 60;

    $a = base64UrlCodificar(json_encode($cabecera));
    $b = base64UrlCodificar(json_encode($datos));
    $firma = hash_hmac('sha256', "$a.$b", $secreto, true);

    return "$a.$b." . base64UrlCodificar($firma);
}

function verificarToken(string $token, string $secreto): ?array {
    $partes = explode('.', $token);
    if (count($partes) !== 3) return null;
    
    [$a, $b, $firmaRecibida] = $partes;

    $firmaEsperada = base64UrlCodificar(hash_hmac('sha256', "$a.$b", $secreto, true));
    if (!hash_equals($firmaEsperada, $firmaRecibida)) return null;

    $datos = json_decode(base64UrlDecodificar($b), true);
    if (($datos['exp'] ?? 0) < time()) return null; // Caducó
    
    return $datos;
}