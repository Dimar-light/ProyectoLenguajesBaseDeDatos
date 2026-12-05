
<?php
require_once __DIR__ . '/../../Model/Shared/Csrf.php';
require_once __DIR__ . '/../../Model/Shared/Session.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Auth/UsuarioModel.php';
require_once __DIR__ . '/../../Model/Shop/CarritoModel.php';

$rutaBase = '/ProyectoLenguajesBaseDeDatos';

// ==========================================
// VALIDAR METODO HTTP
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $rutaBase/View/auth/login.php");
    exit;
}

// ==========================================
// VALIDAR TOKEN CSRF
// ==========================================

ValidarTokenCSRF();

// ==========================================
// OBTENER CREDENCIALES
// ==========================================

$email = is_string($_POST['email'] ?? null)
    ? trim($_POST['email'])
    : '';

$password = is_string($_POST['password'] ?? null)
    ? $_POST['password']
    : '';

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $password === '' ||
    strlen($email) > 150
) {
    header(
        "Location: $rutaBase/View/auth/login.php?error=1&email="
        . urlencode($email)
    );

    exit;
}

// ==========================================
// VALIDAR CREDENCIALES EN ORACLE
// ==========================================

try {

    $usuarioModel = new UsuarioModel();

    $user = $usuarioModel->buscarPorCorreo($email);

    if (
        !$user ||
        !password_verify(
            $password,
            (string)($user['contrasenna'] ?? '')
        )
    ) {
        header(
            "Location: $rutaBase/View/auth/login.php?error=1&email="
            . urlencode($email)
        );

        exit;
    }

    $idUsuario = (int)($user['consecutivo'] ?? 0);

    $rolUsuario = (int)($user['consecutivoRol'] ?? 0);

    if (
        $idUsuario <= 0 ||
        !in_array($rolUsuario, [1, 2], true)
    ) {
        throw new RuntimeException(
            'Usuario o rol no válido.'
        );
    }

    // ======================================
    // REGENERAR IDENTIFICADOR DE SESION
    // ======================================

    $_SESSION = [];

    if (!session_regenerate_id(true)) {
        throw new RuntimeException(
            'No fue posible regenerar la sesión.'
        );
    }

    $requiereCambioContrasenna = (int)(
        $user['requiereCambioContrasenna'] ?? 0
    );

    // ======================================
    // ALMACENAR DATOS DEL USUARIO
    // ======================================

    $_SESSION['usuario'] = [
        'consecutivo' => $idUsuario,
        'identificacion' => $user['identificacion'] ?? null,
        'nombre' => $user['nombre'],
        'correoElectronico' => $user['correoElectronico'],
        'consecutivoRol' => $rolUsuario,
        'rol' => $user['rolDescripcion'],
        'requiereCambioContrasenna' =>
            $requiereCambioContrasenna
    ];

    $_SESSION['inicio_sesion'] = time();

    // ======================================
    // RECORDAR CORREO ELECTRONICO
    // ======================================

    $esHttps =
        !empty($_SERVER['HTTPS']) &&
        strtolower($_SERVER['HTTPS']) !== 'off';

    $recordarCorreo = isset($_POST['rememberMe']);

    setcookie(
        'remembered_email',
        $recordarCorreo ? $email : '',
        [
            'expires' => $recordarCorreo
                ? time() + (86400 * 30)
                : time() - 3600,

            'path' => '/',
            'secure' => $esHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );

    // ======================================
    // CAMBIO OBLIGATORIO DE CONTRASENA
    // ======================================

    if ($requiereCambioContrasenna === 1) {

        header(
            "Location: $rutaBase/View/auth/cambiar-contrasenna.php?temporary=1"
        );

        exit;
    }

    // ======================================
    // SINCRONIZAR CARRITO DEL CLIENTE
    // ======================================

    if ($rolUsuario === 2) {

        SincronizarCarritoModel($idUsuario);
    }

    header(
        "Location: $rutaBase/View/shop/shop.php?login=success"
    );

    exit;

} catch (Throwable $exception) {

    error_log(
        'LoginController: ' .
        $exception->getMessage()
    );

    CerrarSesionSegura();

    header(
        "Location: $rutaBase/View/auth/login.php?error=1&email="
        . urlencode($email)
    );

    exit;
}
