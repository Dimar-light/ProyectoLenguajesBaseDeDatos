<?php

session_start();

require_once __DIR__ . '/../Model/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../View/login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header('Location: ../View/login.php?error=1&email=' . urlencode($email));
    exit;
}

try {
    $connection = Database::getConnection();
    $statement = $connection->prepare('CALL sp_validar_login(?)');

    if (!$statement) {
        throw new RuntimeException('No fue posible preparar la consulta de inicio de sesión.');
    }

    $statement->bind_param('s', $email);
    $statement->execute();
    $result = $statement->get_result();
    $user = $result ? $result->fetch_assoc() : null;

    $statement->close();

    while ($connection->more_results() && $connection->next_result()) {
        $pendingResult = $connection->store_result();
        if ($pendingResult instanceof mysqli_result) {
            $pendingResult->free();
        }
    }

    $isValidPassword = false;

    if ($user) {
        $storedPassword = (string) ($user['contrasenna'] ?? '');
        $isValidPassword = password_verify($password, $storedPassword)
            || hash_equals($storedPassword, $password);
    }

    if (!$user || !$isValidPassword) {
        header('Location: ../View/login.php?error=1&email=' . urlencode($email));
        exit;
    }

    $_SESSION['usuario'] = [
        'consecutivo' => (int) $user['consecutivo'],
        'identificacion' => $user['identificacion'],
        'nombre' => $user['nombre'],
        'correoElectronico' => $user['correoElectronico'],
        'consecutivoRol' => (int) $user['consecutivoRol'],
        'rol' => $user['rolDescripcion'],
    ];

    if (isset($_POST['rememberMe'])) {
        setcookie('remembered_email', $email, time() + (86400 * 30), '/');
    } else {
        setcookie('remembered_email', '', time() - 3600, '/');
    }

    header('Location: ../View/shop.php?login=success');
    exit;
} catch (Throwable $exception) {
    header('Location: ../View/login.php?error=1&email=' . urlencode($email));
    exit;
}