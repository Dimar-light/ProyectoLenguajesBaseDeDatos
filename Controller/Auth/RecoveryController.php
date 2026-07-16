<?php

session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shared/UtilitarioModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

function limpiarResultadosPendientesRecuperacion(mysqli $connection): void
{
    while ($connection->more_results() && $connection->next_result()) {
        $pendingResult = $connection->store_result();
        if ($pendingResult instanceof mysqli_result) {
            $pendingResult->free();
        }
    }
}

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
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'gamezonewebsite1@gmail.com';
    $mail->Password = str_replace(' ', '', 'igih etto rlxm doar');
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom('gamezonewebsite1@gmail.com', 'GameZone');
    $mail->addAddress($email, $nombre);
    $mail->isHTML(true);
    $mail->Subject = 'GameZone - Recuperacion de contrasena';
    $safeName = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
    $safeTemporaryPassword = htmlspecialchars($temporaryPassword, ENT_QUOTES, 'UTF-8');
    $mail->Body = "
        <div style='margin:0; padding:32px 16px; background:#06070b; background-image:radial-gradient(circle at top, rgba(0,255,163,0.18), transparent 35%), radial-gradient(circle at bottom right, rgba(0,179,255,0.18), transparent 30%); font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif; color:#f5f7ff;'>
            <div style='max-width:640px; margin:0 auto; border:1px solid rgba(0,255,163,0.22); border-radius:24px; overflow:hidden; background:#0d111b; box-shadow:0 24px 60px rgba(0,0,0,0.45);'>
                <div style='padding:28px 32px; background:linear-gradient(135deg, #00ffa3 0%, #00b3ff 100%); color:#04111c;'>
                    <div style='font-size:12px; font-weight:800; letter-spacing:3px; text-transform:uppercase; opacity:0.85;'>GameZone Security</div>
                    <h1 style='margin:10px 0 0; font-size:32px; line-height:1.1; font-weight:900;'>Recuperacion de acceso</h1>
                </div>
                <div style='padding:32px;'>
                    <p style='margin:0 0 16px; font-size:16px; color:#dfe7ff;'>Hola <strong style='color:#ffffff;'>{$safeName}</strong>,</p>
                    <p style='margin:0 0 18px; font-size:15px; line-height:1.7; color:#b8c4e3;'>Recibimos una solicitud para recuperar el acceso a tu cuenta de <strong style='color:#00ffa3;'>GameZone</strong>. Hemos generado una contrasena temporal para que puedas volver a entrar.</p>
                    <div style='margin:24px 0; padding:24px; border-radius:20px; background:linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.015)); border:1px solid rgba(0,179,255,0.22); text-align:center;'>
                        <div style='font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#7f8db0; margin-bottom:10px;'>Contrasena temporal</div>
                        <div style='display:inline-block; padding:14px 22px; border-radius:14px; background:#09111f; border:1px solid rgba(0,255,163,0.28); font-size:28px; font-weight:900; letter-spacing:4px; color:#00ffa3;'>{$safeTemporaryPassword}</div>
                    </div>
                    <p style='margin:0 0 12px; font-size:15px; line-height:1.7; color:#dfe7ff;'>Ingresa con esta contrasena temporal y actualiza tu clave inmediatamente.</p>
                    <p style='margin:0 0 20px; font-size:14px; line-height:1.7; color:#98a7cb;'>Por seguridad, te recomendamos no compartir esta informacion y cambiar la contrasena apenas entres a la plataforma.</p>
                    <div style='padding:16px 18px; border-radius:16px; background:rgba(0,255,163,0.08); border:1px solid rgba(0,255,163,0.16); color:#dffcf2; font-size:13px; line-height:1.6;'>
                        Si no solicitaste este cambio, ignora este correo y revisa la seguridad de tu cuenta.
                    </div>
                </div>
                <div style='padding:18px 32px; border-top:1px solid rgba(255,255,255,0.06); background:#0a0e16; color:#7f8db0; font-size:12px; letter-spacing:0.4px;'>
                    GameZone | Acceso seguro para jugadores
                </div>
            </div>
        </div>
    ";
    $mail->AltBody = "Hola {$nombre},\n\n"
        . "Solicitaste recuperar el acceso a GameZone.\n"
        . "Tu contrasena temporal es: {$temporaryPassword}\n\n"
        . "Ingresa a la plataforma con esa contrasena y actualizala de inmediato.\n"
        . "Si no solicitaste este cambio, ignora este correo.\n\n"
        . "Equipo GameZone";

    return $mail->send();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /AvanzadaWebProyecto/View/auth/recuperar-acceso.php');
    exit;
}

$email = trim($_POST['email'] ?? '');

if ($email === '') {
    header('Location: /AvanzadaWebProyecto/View/auth/recuperar-acceso.php?error=empty');
    exit;
}

$connection = null;

try {
    $connection = OpenDB();
    $statement = $connection->prepare('CALL spValidarCorreoRecuperacion(?)');

    if (!$statement) {
        throw new RuntimeException('No fue posible preparar la recuperación de contraseña.');
    }

    $statement->bind_param('s', $email);
    $statement->execute();
    $result = $statement->get_result();
    $user = $result ? $result->fetch_assoc() : null;

    $statement->close();
    limpiarResultadosPendientesRecuperacion($connection);

    if (!$user) {
        CloseDB($connection);
        header('Location: /AvanzadaWebProyecto/View/auth/recuperar-acceso.php?error=notfound&email=' . urlencode($email));
        exit;
    }

    $temporaryPassword = generarContrasennaTemporal();

    if (!enviarCorreoRecuperacion($email, (string) $user['nombre'], $temporaryPassword)) {
        CloseDB($connection);
        header('Location: /AvanzadaWebProyecto/View/auth/recuperar-acceso.php?error=mail&email=' . urlencode($email));
        exit;
    }

    $passwordHash = password_hash($temporaryPassword, PASSWORD_DEFAULT);
    $updateStatement = $connection->prepare('CALL spGuardarContrasennaTemporal(?, ?)');

    if (!$updateStatement) {
        throw new RuntimeException('No fue posible guardar la contraseña temporal.');
    }

    $updateStatement->bind_param('ss', $email, $passwordHash);
    $updateStatement->execute();
    $updateStatement->close();

    limpiarResultadosPendientesRecuperacion($connection);
    CloseDB($connection);

    header('Location: /AvanzadaWebProyecto/View/auth/recuperar-acceso.php?success=1&email=' . urlencode($email));
    exit;
} catch (Throwable $exception) {
    if ($connection instanceof mysqli) {
        CloseDB($connection);
    }

    if (function_exists('AddError')) {
        AddError($exception, 'RecoveryController');
    }

    header('Location: /AvanzadaWebProyecto/View/auth/recuperar-acceso.php?error=mail&email=' . urlencode($email));
    exit;
}