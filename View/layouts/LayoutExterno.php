<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();
function MostrarHeaderExterno(array $opciones = []): void
{
    $titulo = $opciones['titulo'] ?? 'GameZone';
    $navActivo = $opciones['navActivo'] ?? '';
    $extraHead = $opciones['extraHead'] ?? '';

    $usuarioActivo = $_SESSION['usuario'] ?? null;
    $nombreUsuario = $usuarioActivo['nombre'] ?? null;
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="apple-touch-icon" href="/ProyectoLenguajesBaseDeDatos/public/assets/img/apple-icon.png">
        <link rel="shortcut icon" type="image/x-icon" href="/ProyectoLenguajesBaseDeDatos/public/assets/img/favicon.ico">
        <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/templatemo.css">
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap">
        <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/fontawesome.min.css">
        <?php echo $extraHead; ?>
    </head>

    <body>
        <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
            <div class="container text-light">
                <div class="w-100 d-flex justify-content-between">
                    <div>
                        <i class="fa fa-envelope mx-2"></i>
                        <a class="navbar-sm-brand text-light text-decoration-none"
                            href="mailto:gamezonewebsite1@gmail.com">gamezonewebsite1@gmail.com</a>
                        <i class="fa fa-phone mx-2"></i>
                        <a class="navbar-sm-brand text-light text-decoration-none" href="tel:50670001234">+506 7000-1234</a>
                    </div>
                    <div>
                        <a class="text-light" href="https://www.facebook.com/" target="_blank" rel="noreferrer"><i
                                class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                        <a class="text-light" href="https://www.instagram.com/" target="_blank" rel="noreferrer"><i
                                class="fab fa-instagram fa-sm fa-fw me-2"></i></a>
                        <a class="text-light" href="https://twitter.com/" target="_blank" rel="noreferrer"><i
                                class="fab fa-twitter fa-sm fa-fw me-2"></i></a>
                    </div>
                </div>
            </div>
        </nav>

        <nav class="navbar navbar-expand-lg navbar-light shadow">
            <div class="container d-flex justify-content-between align-items-center">
                <a class="navbar-brand text-success logo h1 align-self-center"
                    href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">GameZone</a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#templatemo_main_nav" aria-controls="templatemo_main_nav" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between"
                    id="templatemo_main_nav">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                            <li class="nav-item"><a class="nav-link <?php echo $navActivo === 'inicio' ? 'active' : ''; ?>"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">Inicio</a></li>
                            <li class="nav-item"><a
                                    class="nav-link <?php echo $navActivo === 'nosotros' ? 'active' : ''; ?>"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/about.php">Nosotros</a></li>
                            <li class="nav-item"><a class="nav-link <?php echo $navActivo === 'tienda' ? 'active' : ''; ?>"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php">Tienda</a></li>
                            <li class="nav-item"><a
                                    class="nav-link <?php echo $navActivo === 'contacto' ? 'active' : ''; ?>"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/contact.php">Contacto</a></li>
                        </ul>
                    </div>
                    <div class="navbar align-self-center d-flex align-items-center gap-3">
                        <a class="nav-icon d-none d-lg-inline" href="#" data-bs-toggle="modal"
                            data-bs-target="#templatemo_search">
                            <i class="fa fa-fw fa-search text-dark"></i>
                        </a>
                        <?php if ($nombreUsuario): ?>
                            <span
                                class="small text-dark"><?php echo htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?></span>
                            <form action="/ProyectoLenguajesBaseDeDatos/Controller/Auth/LogoutController.php" method="POST"
                                class="d-inline m-0">
                                <?php echo CampoCSRF(); ?>
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Cerrar sesión
                                </button>
                            </form>
                        <?php else: ?>
                            <a class="btn btn-outline-success btn-sm"
                                href="/ProyectoLenguajesBaseDeDatos/View/auth/login.php">Iniciar sesión</a>
                            <a class="btn btn-outline-secondary btn-sm"
                                href="/ProyectoLenguajesBaseDeDatos/View/auth/register.php">Registrarse</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>

        <div class="modal fade bg-white" id="templatemo_search" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="w-100 pt-1 mb-5 text-right">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form action="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php" method="get"
                    class="modal-content modal-body border-0 p-0">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="q" placeholder="Buscar juegos o accesorios...">
                        <button type="submit" class="input-group-text bg-success text-light">
                            <i class="fa fa-fw fa-search text-white"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php
}

function MostrarFooterExterno(string $extraScripts = ''): void
{
    ?>
        <footer class="bg-dark" id="tempaltemo_footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 pt-5">
                        <h2 class="h2 text-success border-bottom pb-3 border-light logo">GameZone</h2>
                        <ul class="list-unstyled text-light footer-link-list">
                            <li><i class="fas fa-map-marker-alt fa-fw"></i> San José, Costa Rica</li>
                            <li><i class="fa fa-phone fa-fw"></i>
                                <a class="text-decoration-none" href="tel:50670001234">+506 7000-1234</a>
                            </li>
                            <li><i class="fa fa-envelope fa-fw"></i>
                                <a class="text-decoration-none"
                                    href="mailto:gamezonewebsite1@gmail.com">gamezonewebsite1@gmail.com</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4 pt-5">
                        <h2 class="h2 text-light border-bottom pb-3 border-light">Secciones</h2>
                        <ul class="list-unstyled text-light footer-link-list">
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">Inicio</a></li>
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/about.php">Nosotros</a></li>
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php">Tienda</a></li>
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/contact.php">Contacto</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4 pt-5">
                        <h2 class="h2 text-light border-bottom pb-3 border-light">Atención</h2>
                        <ul class="list-unstyled text-light footer-link-list">
                            <li>Consultas de productos</li>
                            <li>Soporte de compras</li>
                            <li>Seguimiento de pedidos</li>
                            <li>Alianzas comerciales</li>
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
                                <a class="text-light text-decoration-none" target="_blank" rel="noreferrer"
                                    href="https://www.facebook.com/"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                            </li>
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" target="_blank" rel="noreferrer"
                                    href="https://www.instagram.com/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                            </li>
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" target="_blank" rel="noreferrer"
                                    href="https://twitter.com/"><i class="fab fa-twitter fa-lg fa-fw"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="w-100 bg-black py-3">
                <div class="container">
                    <div class="row pt-2">
                        <div class="col-12">
                            <p class="text-left text-light mb-0">Copyright &copy; 2026 GameZone</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/jquery-1.11.0.min.js"></script>
        <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/jquery-migrate-1.2.1.min.js"></script>
        <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/bootstrap.bundle.min.js"></script>
        <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/templatemo.js"></script>
        <?php echo $extraScripts; ?>
    </body>

    </html>
    <?php
}
?>