<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function MostrarHeader()
{
    $usuarioLogueado = isset($_SESSION["id_usuario"]);
    $esAdmin = (isset($_SESSION["id_rol"]) && $_SESSION["id_rol"] == 1);
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>GameZone | Videojuegos y Perifericos</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/templatemo.css">
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
        <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    </head>

    <body>

        <nav class="navbar navbar-expand-lg navbar-light shadow">
            <div class="container d-flex justify-content-between align-items-center">
                <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">
                    GameZone
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#nav_principal">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between"
                    id="nav_principal">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Inicio</a>
                            </li>

                            <?php if ($usuarioLogueado && $esAdmin): ?>
                                <li class="nav-item">
                                    <a class="nav-link text-danger" href="productos_admin.php">Productos</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-danger" href="usuarios_admin.php">Usuarios</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-success" href="inventario.php"><strong>Control de
                                            Inventario</strong></a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="navbar align-self-center d-flex align-items-center gap-2">
                        <?php if (!$usuarioLogueado): ?>
                            <a href="login.php" class="btn btn-outline-success">Inicio Sesión</a>
                            <a href="register.php" class="btn btn-outline-success">Registrarse</a>
                        <?php else: ?>
                            <span class="navbar-text me-2">¡Hola, <?php echo $_SESSION["nombre"]; ?>!</span>
                            <a href="../Controller/UsuarioController.php?op=logout" class="btn btn-outline-danger">Salir</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
        <?php
}

function MostrarFooter()
{
    ?>
        <!-- Start Footer -->
        <footer class="bg-dark" id="tempaltemo_footer">
            <div class="container">
                <div class="row">

                    <div class="col-md-4 pt-5">
                        <h2 class="h2 text-success border-bottom pb-3 border-light logo">GameZone</h2>
                        <ul class="list-unstyled text-light footer-link-list">
                            <li>
                                <i class="fas fa-map-marker-alt fa-fw"></i>
                                San Jose, Costa Rica
                            </li>
                            <li>
                                <i class="fa fa-phone fa-fw"></i>
                                <a class="text-decoration-none" href="tel:555-123-4567">555-123-4567</a>
                            </li>
                            <li>
                                <i class="fa fa-envelope fa-fw"></i>
                                <a class="text-decoration-none" href="mailto:hola@gamezone.com">hola@gamezone.com</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-md-4 pt-5">
                        <h2 class="h2 text-light border-bottom pb-3 border-light">Productos</h2>
                        <ul class="list-unstyled text-light footer-link-list">
                            <li><a class="text-decoration-none" href="#">Videojuegos</a></li>
                            <li><a class="text-decoration-none" href="#">Controles</a></li>
                            <li><a class="text-decoration-none" href="#">Headsets</a></li>
                            <li><a class="text-decoration-none" href="#">Teclados mecanicos</a></li>
                            <li><a class="text-decoration-none" href="#">Mouse gamer</a></li>
                            <li><a class="text-decoration-none" href="#">Sillas y escritorios</a></li>
                            <li><a class="text-decoration-none" href="#">Accesorios RGB</a></li>
                        </ul>
                    </div>

                    <div class="col-md-4 pt-5">
                        <h2 class="h2 text-light border-bottom pb-3 border-light">Informacion</h2>
                        <ul class="list-unstyled text-light footer-link-list">
                            <li><a class="text-decoration-none" href="#">Inicio</a></li>
                            <li><a class="text-decoration-none" href="#">Nosotros</a></li>
                            <li><a class="text-decoration-none" href="#">Tiendas</a></li>
                            <li><a class="text-decoration-none" href="#">Preguntas frecuentes</a></li>
                            <li><a class="text-decoration-none" href="#">Contacto</a></li>
                        </ul>
                    </div>

                </div>

                <div class="row text-light mb-4">
                    <div class="col-12 mb-3">
                        <div class="w-100 my-3 border-top border-light"></div>
                    </div>
                    <div class="col-auto me-auto">
                        <ul class="list-inline text-left footer-icons">
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" target="_blank" href="http://facebook.com/"><i
                                        class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                            </li>
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" target="_blank"
                                    href="https://www.instagram.com/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                            </li>
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" target="_blank" href="https://twitter.com/"><i
                                        class="fab fa-twitter fa-lg fa-fw"></i></a>
                            </li>
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" target="_blank"
                                    href="https://www.linkedin.com/"><i class="fab fa-linkedin fa-lg fa-fw"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-auto">
                        <label class="sr-only" for="subscribeEmail">Email address</label>
                        <div class="input-group mb-2">
                            <input type="text" class="form-control bg-dark border-light" id="subscribeEmail"
                                placeholder="Correo electronico">
                            <div class="input-group-text btn-success text-light">Suscribirme</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-100 bg-black py-3">
                <div class="container">
                    <div class="row pt-2">
                        <div class="col-12">
                            <p class="text-left text-light">
                                Copyright &copy; 2026 GameZone
                                | Designed by <a rel="sponsored" href="https://templatemo.com"
                                    target="_blank">TemplateMo</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- End Footer -->

        <!-- Carga de Scripts Globales -->
        <script src="assets/js/jquery-1.11.0.min.js"></script>
        <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/templatemo.js"></script>
    </body>

    </html>
    <?php
}
?>