<?php

session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shared/UtilitarioModel.php';

function limpiarResultadosPendientesCambio(mysqli $connection): void
{
    while ($connection->more_results() && $connection->next_result()) {
        $pendingResult = $connection->store_result();
        if ($pendingResult instanceof mysqli_result) {
            $pendingResult->free();
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /AvanzadaWebProyecto/View/auth/cambiar-contrasenna.php');
    exit;
}

$usuario = $_SESSION['usuario'] ?? null;

if (!$usuario) {
    header('Location: /AvanzadaWebProyecto/View/auth/login.php');
    exit;
}

$newPassword = trim($_POST['newPassword'] ?? '');
$confirmPassword = trim($_POST['confirmPassword'] ?? '');

if (strlen($newPassword) < 8) {
    header('Location: /AvanzadaWebProyecto/View/auth/cambiar-contrasenna.php?error=length');
    exit;
}

if ($newPassword !== $confirmPassword) {
    header('Location: /AvanzadaWebProyecto/View/auth/cambiar-contrasenna.php?error=mismatch');
    exit;
}

$connection = null;

try {
    $connection = OpenDB();
    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $statement = $connection->prepare('CALL spActualizarContrasennaUsuario(?, ?)');

    if (!$statement) {
        throw new RuntimeException('No fue posible preparar el cambio de contraseña.');
    }

    $userId = (int) $usuario['consecutivo'];
    $statement->bind_param('is', $userId, $passwordHash);
    $statement->execute();
    $statement->close();

    limpiarResultadosPendientesCambio($connection);
    CloseDB($connection);

    $_SESSION['usuario']['requiereCambioContrasenna'] = 0;

    header('Location: /AvanzadaWebProyecto/View/auth/login.php?passwordChanged=1&email=' . urlencode((string) $usuario['correoElectronico']));
    exit;
} catch (Throwable $exception) {
    if ($connection instanceof mysqli) {
        CloseDB($connection);
    }

    if (function_exists('AddError')) {
        AddError($exception, 'ChangePasswordController');
    }

    header('Location: /AvanzadaWebProyecto/View/auth/cambiar-contrasenna.php?error=server');
    exit;
}