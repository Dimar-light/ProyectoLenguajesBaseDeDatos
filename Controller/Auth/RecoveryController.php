<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Auth/UsuarioModel.php';
require_once __DIR__ . '/../../Model/Shared/EmailService.php';

function generarContrasennaTemporal(int $length = 10): string
{
    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $charactersLength = strlen($characters);
    $password = '';

    for ($index = 0; $index < $length; $index++) {
        $password .= $characters[random_int(0, $charactersLength - 1)];
    }

    return $password;
}

function enviarCorreoRecuperacion(string $email, string $nombre, string $temporaryPassword): bool
{
    try {
        $mail = crearMailer();
        $mail->addAddress($email, $nombre);
        $mail->Subject = 'GameZone - Recuperacion de contrasena';

        $safeName = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
        $safeTemporaryPassword = htmlspecialchars($temporaryPassword, ENT_QUOTES, 'UTF-8');

        $mail->Body = cargarPlantillaCorreo('recuperacion-contrasena.html', [
            'NOMBRE' => $safeName,
            'CONTRASENA_TEMPORAL' => $safeTemporaryPassword,
        ]);

        $mail->AltBody = "Hola {$nombre},\n\n"
            . "Solicitaste recuperar el acceso a GameZone.\n"
            . "Tu contrasena temporal es: {$temporaryPassword}\n\n"
            . "Ingresa a la plataforma con esa contrasena y actualizala de inmediato.\n"
            . "Si no solicitaste este cambio, ignora este correo.\n\n"
            . "Equipo GameZone";

        return $mail->send();
    } catch (Throwable $e) {
        error_log(
            'Error PHPMailer: ' . $e->getMessage()
        );

        return false;
    }
}

// ==========================================
// VALIDAR METODO HTTP
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/recuperar-acceso.php');
    exit;
}

// ==========================================
// VALIDAR TOKEN CSRF
// ==========================================

ValidarTokenCSRF();

$email = trim($_POST['email'] ?? '');

if ($email === '') {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/recuperar-acceso.php?error=empty');
    exit;
}

try {
    $usuarioModel = new UsuarioModel();
    $user = $usuarioModel->buscarParaRecuperacion($email);

    if (!$user) {
        header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/recuperar-acceso.php?error=notfound&email=' . urlencode($email));
        exit;
    }

    $temporaryPassword = generarContrasennaTemporal();

    if (!enviarCorreoRecuperacion($email, (string) $user['nombre'], $temporaryPassword)) {
        header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/recuperar-acceso.php?error=mail&email=' . urlencode($email));
        exit;
    }

    $passwordHash = password_hash($temporaryPassword, PASSWORD_DEFAULT);

    if (
        !$usuarioModel->guardarContrasennaTemporal(
            (int) $user['consecutivo'],
            $passwordHash
        )
    ) {
        header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/recuperar-acceso.php?error=mail&email=' . urlencode($email));
        exit;
    }

    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/recuperar-acceso.php?success=1&email=' . urlencode($email));
    exit;
} catch (Throwable $exception) {
    error_log(
        'RecoveryController: ' .
        $exception->getMessage()
    );

    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/recuperar-acceso.php?error=mail&email=' . urlencode($email));
    exit;
}