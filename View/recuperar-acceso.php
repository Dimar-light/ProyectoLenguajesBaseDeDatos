<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Recuperar Acceso</title>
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
                <a href="index.php" class="btn btn-outline-success">
                    Volver al inicio
                </a>
            </div>
        </div>
    </nav>
    <!-- End Header -->


    <!-- FORMULARIO DE RECUPERACIÓN -->
        <section class="login-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-sm-10 col-md-7 col-lg-5">

                        <div class="login-card">

                            <div class="login-card__header">
                                <h1 class="login-card__title">Recuperar acceso</h1>
                                <p class="login-card__subtitle">Te enviaremos un enlace a tu correo</p>
                            </div>

                            <!-- Mensaje de error -->
                            <div class="alert alert-danger d-none" id="recoverError" role="alert">
                                <i class="fa fa-exclamation-circle me-2"></i>
                                <span id="recoverErrorText">No encontramos ese correo registrado.</span>
                            </div>

                            <!-- Mensaje de éxito -->
                            <div class="alert alert-success d-none" id="recoverSuccess" role="alert">
                                <i class="fa fa-check-circle me-2"></i>
                                ¡Enlace enviado! Revisa tu bandeja de entrada.
                            </div>

                            <form id="recoverForm" action="" method="POST" novalidate>

                                <div class="mb-4">
                                    <label for="recoveryEmail" class="form-label">Correo electrónico</label>
                                    <input
                                        type="email"
                                        class="form-control"
                                        id="recoveryEmail"
                                        name="email"
                                        placeholder="tu@correo.com"
                                        autocomplete="email"
                                        required>
                                </div>

                                <button type="submit" class="btn btn-success w-100 btn-lg">
                                    Enviar enlace de recuperación
                                </button>

                            </form>

                            <hr class="my-4">

                            <p class="text-center text-muted small mb-0">
                                ¿Recordaste tu contraseña?
                                <a href="login.php" class="text-success fw-medium text-decoration-none">Iniciar sesión</a>
                            </p>

                        </div>
                        </div>
                    </div>
                </div>
            </section>

    <!-- Start Script -->
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
</body>

</html>