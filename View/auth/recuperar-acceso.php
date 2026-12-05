<?php
session_start();
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

$recoverError = $_GET['error'] ?? '';
$recoverSuccess = isset($_GET['success']);
$savedEmail = htmlspecialchars($_GET['email'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Recuperar Acceso</title>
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

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success logo h1 align-self-center" href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">
                GameZone
            </a>

            <div class="navbar align-self-center d-flex gap-2">
                <a href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php" class="btn btn-outline-success">
                    Volver al inicio
                </a>
            </div>
        </div>
    </nav>
    <!-- End Header -->

    <!-- Formulario de Recuperación -->
<section class="login-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">

                <div class="login-card">

                    <div class="login-card__header">
                        <h1 class="login-card__title">Recuperar acceso</h1>
                        <p class="login-card__subtitle">Te enviaremos una contrase&ntilde;a temporal a tu correo</p>
                    </div>

                    <!-- Mensaje de error -->
                    <div class="alert alert-danger <?php echo $recoverError !== '' ? '' : 'd-none'; ?>" id="recoverError" role="alert">
                        <i class="fa fa-exclamation-circle me-2"></i>
                        <span id="recoverErrorText">
                            <?php
                            if ($recoverError === 'mail') {
                                echo 'No fue posible enviar el correo. Revisa la configuraci&oacute;n de correo del servidor.';
                            } elseif ($recoverError === 'empty') {
                                echo 'Debes ingresar un correo electr&oacute;nico.';
                            } else {
                                echo 'No encontramos un usuario activo con ese correo.';
                            }
                            ?>
                        </span>
                    </div>

                    <!-- Mensaje de éxito -->
                    <div class="alert alert-success <?php echo $recoverSuccess ? '' : 'd-none'; ?>" id="recoverSuccess" role="alert">
                        <i class="fa fa-check-circle me-2"></i>
                        Contrase&ntilde;a temporal enviada. Revisa tu bandeja de entrada e inicia sesi&oacute;n para actualizarla.
                    </div>

                    <form id="recoverForm" action="/ProyectoLenguajesBaseDeDatos/Controller/Auth/RecoveryController.php" method="POST" novalidate>
                        <?php echo CampoCSRF(); ?>

                        <div class="mb-4">
                            <label for="recoveryEmail" class="form-label">Correo electrónico</label>
                            <input
                                type="email"
                                class="form-control"
                                id="recoveryEmail"
                                name="email"
                                value="<?php echo $savedEmail; ?>"
                                placeholder="tu@correo.com"
                                autocomplete="email"
                                required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 btn-lg">
                            Enviar contrase&ntilde;a temporal
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Fin del Formulario -->

    <!-- Start Script -->
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/jquery-1.11.0.min.js"></script>
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/templatemo.js"></script>
    <!-- End Script -->

</body>

</html>