<?php

require_once __DIR__ . '/Session.php';

function GenerarTokenCSRF(): string
{
    IniciarSesionSegura();

    if (
        empty($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token'])
    ) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

function CampoCSRF(): string
{
    $token = htmlspecialchars(
        GenerarTokenCSRF(),
        ENT_QUOTES,
        'UTF-8'
    );

    return '<input type="hidden" name="csrf_token" value="'
        . $token . '">';
}

function ValidarTokenCSRF(): void
{
    IniciarSesionSegura();

    $tokenSesion = $_SESSION['csrf_token'] ?? null;
    $tokenRecibido = $_POST['csrf_token'] ?? null;

    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !is_string($tokenSesion) ||
        !is_string($tokenRecibido) ||
        $tokenSesion === '' ||
        !hash_equals($tokenSesion, $tokenRecibido)
    ) {
        http_response_code(403);

        exit(
            'Solicitud no autorizada. '
            . 'Token de seguridad invalido.'
        );
    }
}