<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Shared/EmailService.php';

function redirectToContact(): void
{
    header('Location: /ProyectoLenguajesBaseDeDatos/View/shop/contact.php');
    exit;
}

function sendContactMail(
    string $name,
    string $email,
    string $subject,
    string $message
): void {
    $mail = crearMailer();

    $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safeSubject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

    $mail->addAddress($mail->Username, 'GameZone');
    $mail->addReplyTo($email, $name);
    $mail->Subject = 'Contacto GameZone - ' . $subject;

    $mail->Body = "
        <div style='margin:0; padding:32px 16px; background:#0b1220; font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif; color:#e5eefb;'>
            <div style='max-width:640px; margin:0 auto; background:#111827; border:1px solid rgba(34,197,94,0.18); border-radius:20px; overflow:hidden;'>
                <div style='padding:24px 28px; background:linear-gradient(135deg, #198754, #0f766e);'>
                    <div style='font-size:12px; text-transform:uppercase; letter-spacing:2px; font-weight:700;'>GameZone</div>
                    <h1 style='margin:10px 0 0; font-size:28px; color:#ffffff;'>Nuevo mensaje de contacto</h1>
                </div>
                <div style='padding:28px;'>
                    <p style='margin:0 0 12px;'><strong>Nombre:</strong> {$safeName}</p>
                    <p style='margin:0 0 12px;'><strong>Correo:</strong> {$safeEmail}</p>
                    <p style='margin:0 0 12px;'><strong>Asunto:</strong> {$safeSubject}</p>
                    <div style='margin-top:20px; padding:20px; border-radius:16px; background:#0f172a; border:1px solid rgba(148,163,184,0.15); line-height:1.7;'>{$safeMessage}</div>
                </div>
            </div>
        </div>
    ";

    $mail->AltBody =
        "Nuevo mensaje de contacto de GameZone\n\n"
        . "Nombre: {$name}\n"
        . "Correo: {$email}\n"
        . "Asunto: {$subject}\n\n"
        . "Mensaje:\n{$message}";

    if (!$mail->send()) {
        throw new RuntimeException('No fue posible enviar el mensaje.');
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToContact();
}

ValidarTokenCSRF();

// Obtener datos del formulario
$name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
$email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
$subject = trim(is_string($_POST['subject'] ?? null) ? $_POST['subject'] : '');
$message = trim(is_string($_POST['message'] ?? null) ? $_POST['message'] : '');

$_SESSION['contact_form_old'] = [
    'name' => $name,
    'email' => $email,
    'subject' => $subject,
    'message' => $message,
];

$errors = [];

if ($name === '') {
    $errors[] = 'El nombre es obligatorio.';
}
if (mb_strlen($name) > 100) {
    $errors[] = 'El nombre no puede superar los 100 caracteres.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Debes ingresar un correo electrónico válido.';
}
if ($subject === '') {
    $errors[] = 'El asunto es obligatorio.';
}
if (mb_strlen($subject) > 150 || preg_match('/[\r\n]/', $subject)) {
    $errors[] = 'El asunto contiene valores no válidos.';
}
if (mb_strlen($message) < 10) {
    $errors[] = 'El mensaje debe tener al menos 10 caracteres.';
}
if (mb_strlen($message) > 5000) {
    $errors[] = 'El mensaje no puede superar los 5000 caracteres.';
}

if (!empty($errors)) {
    $_SESSION['contact_form_status'] = 'validation';
    $_SESSION['contact_form_errors'] = $errors;
    redirectToContact();
}

try {
    sendContactMail($name, $email, $subject, $message);
    $_SESSION['contact_form_status'] = 'success';
    unset($_SESSION['contact_form_old'], $_SESSION['contact_form_errors']);
} catch (Throwable $exception) {
    error_log('ContactController: ' . $exception->getMessage());
    $_SESSION['contact_form_status'] = 'error';
}

redirectToContact();
