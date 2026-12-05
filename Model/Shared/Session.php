<?php

// ==========================================
// INICIAR SESION SEGURA
// ==========================================
require_once __DIR__ . '/Database.php';
function IniciarSesionSegura(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {

        $esHttps =
            !empty($_SERVER['HTTPS']) &&
            strtolower($_SERVER['HTTPS']) !== 'off';

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_trans_sid', '0');

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $esHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        session_start();
    }

    ValidarSesionActual();
}

// ==========================================
// VALIDAR PERMISOS ACTUALES EN ORACLE
// ==========================================

function ValidarSesionActual(): void
{
    static $validacionRealizada = false;

    if ($validacionRealizada) {
        return;
    }

    $validacionRealizada = true;

    $usuario = $_SESSION['usuario'] ?? null;

    if (!$usuario) {
        return;
    }

    $rutaBase = '/ProyectoLenguajesBaseDeDatos';

    $rutaActual = $_SERVER['SCRIPT_NAME'] ?? '';

    // Permitir cerrar sesion sin depender de Oracle

    if (
        $rutaActual ===
        $rutaBase . '/Controller/Auth/LogoutController.php'
    ) {
        return;
    }

    $idUsuario = (int) ($usuario['consecutivo'] ?? 0);

    if ($idUsuario <= 0) {

        CerrarSesionSegura();

        header(
            "Location: $rutaBase/View/auth/login.php"
        );

        exit;
    }

    try {

        require_once __DIR__ . '/../Auth/UsuarioModel.php';

        $modelo = new UsuarioModel();

        $datos = $modelo->validarSesionUsuario(
            $idUsuario
        );

    } catch (Throwable $e) {

        error_log(
            'ValidarSesionActual: ' .
            $e->getMessage()
        );

        http_response_code(503);

        exit(
            'No fue posible validar la sesion. '
            . 'Intenta nuevamente mas tarde.'
        );
    }

    // Usuario eliminado, inactivo o con rol invalido

    if (
        !$datos ||
        $datos['estado'] !== 'Activo' ||
        !in_array(
            (int) $datos['consecutivoRol'],
            [1, 2],
            true
        )
    ) {

        CerrarSesionSegura();

        header(
            "Location: $rutaBase/View/auth/login.php?sessionExpired=1"
        );

        exit;
    }

    // Si cambia el rol, exigir una nueva autenticacion

    if (
        (int) $usuario['consecutivoRol'] !==
        (int) $datos['consecutivoRol']
    ) {

        CerrarSesionSegura();

        header(
            "Location: $rutaBase/View/auth/login.php?sessionExpired=1"
        );

        exit;
    }

    // Actualizar informacion de la sesion

    $_SESSION['usuario'] = [
        'consecutivo' =>
            (int) $datos['consecutivo'],

        'identificacion' =>
            $datos['identificacion'] ?? null,

        'nombre' =>
            $datos['nombre'],

        'correoElectronico' =>
            $datos['correoElectronico'],

        'consecutivoRol' =>
            (int) $datos['consecutivoRol'],

        'rol' =>
            $datos['rolDescripcion'],

        'requiereCambioContrasenna' =>
            (int) $datos['requiereCambioContrasenna']
    ];

    // ======================================
    // CAMBIO OBLIGATORIO DE CONTRASENA
    // ======================================

    $rutasPermitidas = [
        $rutaBase .
        '/View/auth/cambiar-contrasenna.php',

        $rutaBase .
        '/Controller/Auth/ChangePasswordController.php',

        $rutaBase .
        '/Controller/Auth/LogoutController.php'
    ];

    if (
        $_SESSION['usuario']['requiereCambioContrasenna'] === 1 &&
        !in_array(
            $rutaActual,
            $rutasPermitidas,
            true
        )
    ) {

        header(
            "Location: $rutaBase/View/auth/cambiar-contrasenna.php?temporary=1"
        );

        exit;
    }
}

// ==========================================
// CERRAR SESION SEGURA
// ==========================================

function CerrarSesionSegura(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return;
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' =>
                $params['samesite'] ?? 'Lax'
        ]);
    }

    session_destroy();
}
