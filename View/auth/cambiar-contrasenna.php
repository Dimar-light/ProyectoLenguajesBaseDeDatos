<?php
require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

$usuario = $_SESSION['usuario'] ?? null;

if (!$usuario) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php');
    exit;
}

$requiereCambio = (int) ($usuario['requiereCambioContrasenna'] ?? 0) === 1;

if (!$requiereCambio) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/shop/shop.php');
    exit;
}

$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Cambiar Contrase&ntilde;a</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="/ProyectoLenguajesBaseDeDatos/public/assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="/ProyectoLenguajesBaseDeDatos/public/assets/img/favicon.ico">

    <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/templatemo.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/login.css">
</head>

<body class="login-page">

    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success logo h1 align-self-center"
                href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">
                GameZone
            </a>
            <div class="navbar align-self-center d-flex gap-2">
                <span class="small text-muted">Actualizando acceso de
                    <?php echo htmlspecialchars((string) $usuario['nombre'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        </div>
    </nav>

    <section class="login-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                    <div class="login-card">
                        <div class="login-card__header">
                            <h1 class="login-card__title">Cambiar contrase&ntilde;a</h1>
                            <p class="login-card__subtitle">Debes definir una nueva contrase&ntilde;a de al menos 8
                                caracteres para continuar.</p>
                        </div>

                        <div class="alert alert-danger <?php echo $error !== '' ? '' : 'd-none'; ?>" role="alert">
                            <i class="fa fa-exclamation-circle me-2"></i>
                            <span>
                                <?php
                                if ($error === 'length') {
                                    echo 'La nueva contrase&ntilde;a debe tener al menos 8 caracteres.';
                                } elseif ($error === 'mismatch') {
                                    echo 'La confirmaci&oacute;n no coincide con la nueva contrase&ntilde;a.';
                                } else {
                                    echo 'No fue posible actualizar la contrase&ntilde;a.';
                                }
                                ?>
                            </span>
                        </div>

                        <form action="/ProyectoLenguajesBaseDeDatos/Controller/Auth/ChangePasswordController.php"
                            method="POST" novalidate>
                            <div class="mb-3">
                                <label for="newPassword" class="form-label">Nueva contrase&ntilde;a</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="newPassword" name="newPassword"
                                        placeholder="M&iacute;nimo 8 caracteres" minlength="8" required>
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('newPassword', this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="confirmPassword" class="form-label">Confirmar contrase&ntilde;a</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="confirmPassword"
                                        name="confirmPassword" placeholder="Repite la nueva contrase&ntilde;a"
                                        minlength="8" required>
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('confirmPassword', this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 btn-lg">
                                Actualizar contrase&ntilde;a
                            </button>
                        </form>
                        <form action="/ProyectoLenguajesBaseDeDatos/Controller/Auth/LogoutController.php" method="POST"
                            class="mt-3">
                            <?php echo CampoCSRF(); ?>
                            <button type="submit" class="btn btn-outline-secondary w-100">
                                Cerrar sesi&oacute;n
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/jquery-1.11.0.min.js"></script>
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/templatemo.js"></script>
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/login.js"></script>

</body>

</html>