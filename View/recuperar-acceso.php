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

    <!-- Formulario de Recuperación -->
    <section class="container py-5 flex-grow-1">
        <div class="row justify-content-center py-5">
            <div class="col-md-6 col-lg-5 shadow p-4 rounded bg-white">
                <div class="text-center mb-4">
                    <h2 class="h2 text-success"><b>¿Olvidaste tu contraseña?</b></h2>
                    <p class="text-muted">Introduce tu correo electrónico registrado y te enviaremos las instrucciones para restablecer tu acceso al servidor.</p>
                </div>
                
                <form action="" method="POST">
                    <div class="mb-4">
                        <label for="recoveryEmail" class="form-label font-weight-bold">Correo Electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text bg-success text-white"><i class="fa fa-envelope"></i></span>
                            <input type="email" class="form-control" id="recoveryEmail" name="email" placeholder="ejemplo@correo.com" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-success btn-lg text-white">Enviar enlace de recuperación</button>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="login.php" class="text-decoration-none text-success"><i class="fa fa-arrow-left me-2"></i>Volver al Inicio de Sesión</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- Fin del Formulario -->

    <!-- Start Script -->
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <!-- End Script -->

</body>

</html>