<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Auth/UsuarioModel.php';

$rutaBase = '/ProyectoLenguajesBaseDeDatos';

// ==========================================
// VALIDAR METODO HTTP
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header(
        "Location: $rutaBase/View/auth/cambiar-contrasenna.php"
    );
    exit;
}

// ==========================================
// VALIDAR TOKEN CSRF
// ==========================================

ValidarTokenCSRF();

$usuario = $_SESSION['usuario'] ?? null;

if (!$usuario) {
    header(
        "Location: $rutaBase/View/auth/login.php"
    );
    exit;
}

if (
    (int) ($usuario['requiereCambioContrasenna'] ?? 0) !== 1
) {
    http_response_code(403);

    exit(
        'No tienes un cambio de contrasena pendiente.'
    );
}

$newPassword = $_POST['newPassword'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

if (
    !is_string($newPassword) ||
    !is_string($confirmPassword)
) {
    header(
        "Location: $rutaBase/View/auth/cambiar-contrasenna.php?error=mismatch"
    );
    exit;
}

if (strlen($newPassword) < 8) {
    header(
        "Location: $rutaBase/View/auth/cambiar-contrasenna.php?error=length"
    );
    exit;
}

if ($newPassword !== $confirmPassword) {
    header(
        "Location: $rutaBase/View/auth/cambiar-contrasenna.php?error=mismatch"
    );
    exit;
}

try {
    $usuarioModel = new UsuarioModel();

    $passwordHash = password_hash(
        $newPassword,
        PASSWORD_DEFAULT
    );

    $userId = (int) $usuario['consecutivo'];

    if (
        !$usuarioModel->actualizarContrasenna(
            $userId,
            $passwordHash
        )
    ) {
        throw new RuntimeException(
            'No fue posible actualizar la contraseña.'
        );
    }

    $correo = (string) $usuario['correoElectronico'];

    // Cerrar la sesion despues del cambio

    CerrarSesionSegura();

    header(
        "Location: $rutaBase/View/auth/login.php?passwordChanged=1&email=" .
        urlencode($correo)
    );

    exit;

} catch (Throwable $exception) {

    error_log(
        'ChangePasswordController: ' .
        $exception->getMessage()
    );

    header(
        "Location: $rutaBase/View/auth/cambiar-contrasenna.php?error=server"
    );

    exit;
}
