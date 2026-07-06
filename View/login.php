<?php
session_start();

$loginError = isset($_GET['error']);
$loginSuccess = isset($_GET['success']);
$rawEmail = $_GET['email'] ?? ($_COOKIE['remembered_email'] ?? '');
$savedEmail = htmlspecialchars($rawEmail, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Iniciar Sesión</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body class="login-page">

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">
                GameZone
            </a>
            <div class="navbar align-self-center d-flex gap-2">
                <a href="index.php" class="btn btn-outline-success">Volver al inicio</a>
            </div>
        </div>
    </nav>
    <!-- Close Header -->

    <!-- Login Section -->
    <section class="login-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-7 col-lg-5">

                    <div class="login-card">

                        <div class="login-card__header">
                            <h1 class="login-card__title">Iniciar sesión</h1>
                            <p class="login-card__subtitle">Accede a tu cuenta GameZone</p>
                        </div>


                        <!-- Mensaje de error -->
                        <div class="alert alert-danger <?php echo $loginError ? '' : 'd-none'; ?>" id="loginError" role="alert">

                        <div class="alert alert-danger d-none" id="loginError" role="alert">

                            <i class="fa fa-exclamation-circle me-2"></i>
                            <span id="loginErrorText">
                                <?php echo $loginError ? 'Credenciales incorrectas o usuario inactivo.' : 'Correo o contraseña incorrectos.'; ?>
                            </span>
                        </div>


                        <!-- Mensaje de éxito -->
                        <div class="alert alert-success <?php echo $loginSuccess ? '' : 'd-none'; ?>" id="loginSuccess" role="alert">

                        <div class="alert alert-success d-none" id="loginSuccess" role="alert">

                            <i class="fa fa-check-circle me-2"></i>
                            ¡Bienvenido de vuelta! Redirigiendo...
                        </div>


                        <form id="loginForm" action="../Controller/LoginController.php" method="POST" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    value="<?php echo $savedEmail; ?>"
                                    placeholder="tu@correo.com"
                                    autocomplete="email"
                                    required>

                        <?php
                        if (session_status() == PHP_SESSION_NONE) {
                            session_start();
                        }
                        if (isset($_SESSION['error_login'])):
                            ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fa fa-exclamation-circle me-2"></i>
                                <span><?php echo $_SESSION['error_login'];
                                unset($_SESSION['error_login']); ?></span>

                            </div>
                        <?php endif; ?>

                        <form action="../Controller/UsuarioController.php?op=login" method="POST" novalidate>

                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" id="email" name="txtCorreo"
                                    placeholder="tu@correo.com" autocomplete="email" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Mínimo 8 caracteres" autocomplete="current-password" required>
                                    <input type="password" class="form-control" id="password" name="txtContrasenna"
                                        placeholder="Mínimo 8 caracteres" required>


                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('password', this)">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberMe" name="rememberMe">
                                    <label class="form-check-label" for="rememberMe">Recordarme</label>
                                </div>
                                <a href="recuperar-acceso.php"
                                    class="text-success text-decoration-none small fw-medium">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            </div>

                            <button type="submit" class="btn btn-success w-100 btn-lg" id="loginBtn" name="loginBtn">
                                Iniciar sesión
                            </button>

                        </form>

                        <hr class="my-4">

                        <p class="text-center text-muted small mb-0">
                            ¿No tienes cuenta?
                            <a href="register.php" class="text-success fw-medium text-decoration-none">Regístrate
                                gratis</a>
                        </p>

                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- End Login Section -->

    <!-- Start Script -->
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/login.js"></script>
    <!-- End Script -->

</body>

</html>