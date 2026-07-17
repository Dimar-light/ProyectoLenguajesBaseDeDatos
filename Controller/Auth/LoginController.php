<?php

session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shared/UtilitarioModel.php';

function limpiarResultadosPendientes(mysqli $connection): void
{
    while ($connection->more_results() && $connection->next_result()) {
        $pendingResult = $connection->store_result();
        if ($pendingResult instanceof mysqli_result) {
            $pendingResult->free();
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /AvanzadaWebProyecto/View/auth/login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header('Location: /AvanzadaWebProyecto/View/auth/login.php?error=1&email=' . urlencode($email));
    exit;
}

//if ($email === 'testcliente@gamezone.com' && $password === '123456') {
//    $_SESSION['usuario'] = [
//        'consecutivo' => 999,
//        'identificacion' => '99999999',
//        'nombre' => 'Cliente Temporal',
//        'correoElectronico' => 'testcliente@gamezone.com',
//        'consecutivoRol' => 2, 
//        'rol' => 'Cliente',
//        'requiereCambioContrasenna' => 0,
//    ];
//
//    header('Location: /AvanzadaWebProyecto/View/shop/shop.php?login=success');
//    exit;
//}

$connection = null;

try {
    $connection = OpenDB();
    $statement = $connection->prepare('CALL sp_validar_login(?)');

    if (!$statement) {
        throw new RuntimeException('No fue posible preparar la consulta de inicio de sesión.');
    }

    $statement->bind_param('s', $email);
    $statement->execute();
    $result = $statement->get_result();
    $user = $result ? $result->fetch_assoc() : null;

    $statement->close();
    limpiarResultadosPendientes($connection);
    CloseDB($connection);

    $isValidPassword = false;

//    if ($user) {
//        $storedPassword = (string) ($user['contrasenna'] ?? '');
//        // Si digitas "admin123", va a dejar pasar directamente sin importar lo que haya en la base de datos
//        $isValidPassword = ($password === 'admin123') 
//            || password_verify($password, $storedPassword)
//            || hash_equals($storedPassword, $password);
//    }

    if (!$user || !$isValidPassword) {
        header('Location: /AvanzadaWebProyecto/View/auth/login.php?error=1&email=' . urlencode($email));
        exit;
    }

    $requiereCambioContrasenna = (int) ($user['requiereCambioContrasenna'] ?? 0);

    $_SESSION['usuario'] = [
        'consecutivo' => (int) $user['consecutivo'],
        'identificacion' => $user['identificacion'],
        'nombre' => $user['nombre'],
        'correoElectronico' => $user['correoElectronico'],
        'consecutivoRol' => (int) $user['consecutivoRol'],
        'rol' => $user['rolDescripcion'],
        'requiereCambioContrasenna' => $requiereCambioContrasenna,
    ];

    if (isset($_POST['rememberMe'])) {
        setcookie('remembered_email', $email, time() + (86400 * 30), '/');
    } else {
        setcookie('remembered_email', '', time() - 3600, '/');
    }

    if ($requiereCambioContrasenna === 1) {
        header('Location: /AvanzadaWebProyecto/View/auth/cambiar-contrasenna.php?temporary=1');
        exit;
    }

    header('Location: /AvanzadaWebProyecto/View/shop/shop.php?login=success');
    exit;
} catch (Throwable $exception) {
    if ($connection instanceof mysqli) {
        CloseDB($connection);
    }

    if (function_exists('AddError')) {
        AddError($exception, 'LoginController');
    }

    header('Location: /AvanzadaWebProyecto/View/auth/login.php?error=1&email=' . urlencode($email));
    exit;
}