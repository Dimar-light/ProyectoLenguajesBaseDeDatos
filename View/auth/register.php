<?php
require_once __DIR__ . '/../../Model/Shared/Csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Controller/Auth/RegisterController.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>GameZone | Crear Cuenta</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/templatemo.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/login.css">
</head>
<body class="login-page">

<nav class="navbar navbar-expand-lg navbar-light shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand text-success logo h1 align-self-center" href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">GameZone</a>
        <div class="navbar align-self-center d-flex gap-2">
            <a href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php" class="btn btn-outline-success">Volver al inicio</a>
        </div>
    </div>
</nav>

<section class="login-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                <div class="login-card">

                    <div class="login-card__header">
                        <h1 class="login-card__title">Crear Cuenta</h1>
                        <p class="login-card__subtitle">Regístrate y forma parte de la comunidad GameZone</p>
                    </div>

                    <?php if ($mensaje !== ''): ?>
                        <div class="alert alert-<?php echo $tipoMensaje; ?>">
                            <i class="fa fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" novalidate>
                        <?php echo CampoCSRF(); ?>

                        <div class="mb-3">
                            <label class="form-label">Nombre completo</label>
                            <input type="text" name="nombre" class="form-control"
                                placeholder="Juan Pérez Rodríguez"
                                value="<?php echo htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="correoElectronico" class="form-control"
                                placeholder="tu@correo.com"
                                value="<?php echo htmlspecialchars($_POST['correoElectronico'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control"
                                placeholder="8888-8888"
                                value="<?php echo htmlspecialchars($_POST['telefono'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <div class="input-group">
                                <input type="password" name="contrasenna" class="form-control"
                                    id="password" placeholder="Mínimo 8 caracteres" required>
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="togglePassword('password', this)">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Confirmar contraseña</label>
                            <div class="input-group">
                                <input type="password" name="confirmarContrasenna" class="form-control"
                                    id="confirmPassword" placeholder="Repite tu contraseña" required>
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="togglePassword('confirmPassword', this)">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="btnRegistrarse" class="btn btn-success w-100 btn-lg">
                            Crear cuenta
                        </button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center text-muted small mb-0">
                        ¿Ya tienes una cuenta?
                        <a href="/ProyectoLenguajesBaseDeDatos/View/auth/login.php" class="text-success fw-medium text-decoration-none">Inicia sesión</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/jquery-1.11.0.min.js"></script>
<script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/bootstrap.bundle.min.js"></script>
<script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/login.js"></script>
</body>
</html>