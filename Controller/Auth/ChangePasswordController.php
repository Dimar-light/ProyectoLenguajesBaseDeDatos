<?php

session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Auth/UsuarioModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php');
    exit;
}

$usuario = $_SESSION['usuario'] ?? null;

if (!$usuario) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php');
    exit;
}

$newPassword = trim($_POST['newPassword'] ?? '');
$confirmPassword = trim($_POST['confirmPassword'] ?? '');

if (strlen($newPassword) < 8) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php?error=length');
    exit;
}

if ($newPassword !== $confirmPassword) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php?error=mismatch');
    exit;
}

try {
    $usuarioModel = new UsuarioModel();
    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $userId = (int) $usuario['consecutivo'];

    if (!$usuarioModel->actualizarContrasenna($userId, $passwordHash)) {
        throw new RuntimeException('No fue posible actualizar la contraseña.');
    }

    $_SESSION['usuario']['requiereCambioContrasenna'] = 0;

    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php?passwordChanged=1&email=' . urlencode((string) $usuario['correoElectronico']));
    exit;
} catch (Throwable $exception) {
    if (function_exists('AddError')) {
        AddError($exception, 'ChangePasswordController');
    }

    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php?error=server');
    exit;
}