<?php

session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Auth/UsuarioModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php?error=1&email=' . urlencode($email));
    exit;
}

try {
    $usuarioModel = new UsuarioModel();
    $user = $usuarioModel->buscarPorCorreo($email);

    $isValidPassword = false;

    if ($user) {
        $storedPassword  = (string)($user['contrasenna'] ?? '');
        $isValidPassword = password_verify($password, $storedPassword);
    }

    if (!$user || !$isValidPassword) {
        header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php?error=1&email=' . urlencode($email));
        exit;
    }

    $requiereCambioContrasenna = (int)($user['requiereCambioContrasenna'] ?? 0);

    $_SESSION['usuario'] = [
        'consecutivo'              => (int)$user['consecutivo'],
        'identificacion'           => $user['identificacion'],
        'nombre'                   => $user['nombre'],
        'correoElectronico'        => $user['correoElectronico'],
        'consecutivoRol'           => (int)$user['consecutivoRol'],
        'rol'                      => $user['rolDescripcion'],
        'requiereCambioContrasenna' => $requiereCambioContrasenna,
    ];

    if (isset($_POST['rememberMe'])) {
        setcookie('remembered_email', $email, time() + (86400 * 30), '/');
    } else {
        setcookie('remembered_email', '', time() - 3600, '/');
    }

    if ($requiereCambioContrasenna === 1) {
        header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php?temporary=1');
        exit;
    }

    header('Location: /ProyectoLenguajesBaseDeDatos/View/shop/shop.php?login=success');
    exit;

} catch (Throwable $exception) {
    if (function_exists('AddError')) {
        AddError($exception, 'LoginController');
    }

    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php?error=1&email=' . urlencode($email));
    exit;
}