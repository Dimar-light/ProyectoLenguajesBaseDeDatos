
<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metodo no permitido.');
}

ValidarTokenCSRF();

CerrarSesionSegura();

header(
    'Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php'
);

exit;
