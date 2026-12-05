<?php

require_once __DIR__ . '/Session.php';

IniciarSesionSegura();

// ==========================================
// GENERAR RUTAS DE RECURSOS PUBLICOS
// ==========================================

function PublicAssetUrl($ruta)
{
    $ruta = trim((string) $ruta);

    if ($ruta === '') {
        return '';
    }

    $baseFolder = '/ProyectoLenguajesBaseDeDatos/';

    if (
        preg_match('/^https?:\/\//i', $ruta) ||
        str_starts_with($ruta, $baseFolder)
    ) {
        return $ruta;
    }

    return $baseFolder . 'public/' . ltrim($ruta, '/');
}
