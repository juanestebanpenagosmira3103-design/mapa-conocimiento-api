<?php
declare(strict_types=1);

function cargarEnv(string $ruta): void {
    if (!is_file($ruta)) return;
    
    foreach (file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
        if (str_starts_with(trim($linea), '#')) continue;
        [$nombre, $valor] = array_pad(explode('=', $linea, 2), 2, '');
        putenv(trim($nombre) . '=' . trim($valor));
    }
}