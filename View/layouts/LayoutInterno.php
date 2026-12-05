<?php
require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

function MostrarHeader(array $opciones = [])
{
    $usuarioActivo = $_SESSION['usuario'] ?? null;
    $usuarioLogueado = $usuarioActivo !== null;
    $esAdmin = $usuarioLogueado && (int) ($usuarioActivo['consecutivoRol'] ?? 0) === 1;
    $nombreUsuario = $usuarioActivo['nombre'] ?? '';
    $titulo = $opciones['titulo'] ?? 'GameZone | Videojuegos y Periféricos';
    $navActivo = $opciones['navActivo'] ?? '';
    $extraHead = $opciones['extraHead'] ?? '';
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
            href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
        <link rel="stylesheet" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/fontawesome.min.css">
        <?php echo $extraHead; ?>
    </head>

    <body>

        <nav class="navbar navbar-expand-lg navbar-light shadow">
            <div class="container d-flex justify-content-between align-items-center">
                <a class="navbar-brand text-success logo h1 align-self-center"
                    href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">GameZone</a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#nav_principal">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between"
                    id="nav_principal">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-around mx-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link <?php echo $navActivo === 'inicio' ? 'active' : ''; ?>"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">Inicio</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $navActivo === 'tienda' ? 'active' : ''; ?>"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php">Tienda</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $navActivo === 'contacto' ? 'active' : ''; ?>"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/contact.php">Contacto</a>
                            </li>
                            <?php if ($esAdmin): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $navActivo === 'admin-productos' ? 'active' : ''; ?>"
                                        href="/ProyectoLenguajesBaseDeDatos/View/admin/admin-productos.php">Productos</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $navActivo === 'admin-usuarios' ? 'active' : ''; ?>"
                                        href="/ProyectoLenguajesBaseDeDatos/View/admin/admin-usuarios.php">Usuarios</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $navActivo === 'inventario' ? 'active' : ''; ?>"
                                        href="/ProyectoLenguajesBaseDeDatos/View/admin/inventario.php">Inventario</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $navActivo === 'ventas' ? 'active' : ''; ?>"
                                        href="/ProyectoLenguajesBaseDeDatos/View/admin/historial-ventas.php">Ventas</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="navbar align-self-center d-flex align-items-center gap-2">
                        <?php if ($usuarioLogueado):
                            $cantidadCarrito = 0;
                            if (!empty($_SESSION['carrito'])) {
                                foreach ($_SESSION['carrito'] as $itemCarrito) {
                                    $cantidadCarrito += (int) ($itemCarrito['cantidad'] ?? 0);
                                }
                            }
                            ?>
                            <a href="/ProyectoLenguajesBaseDeDatos/View/shop/carrito.php"
                                class="btn btn-outline-success btn-sm position-relative me-1">
                                <i class="fas fa-shopping-cart"></i>
                                <?php if ($cantidadCarrito > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <?php echo $cantidadCarrito; ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                        <?php if ($usuarioLogueado): ?>
                            <span class="navbar-text me-2 small">
                                ¡Hola, <?php echo htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?>!
                            </span>
                            <form action="/ProyectoLenguajesBaseDeDatos/Controller/Auth/LogoutController.php" method="POST"
                                class="d-inline m-0">
                                <?php echo CampoCSRF(); ?>
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Salir
                                </button>
                            </form>
                        <?php else: ?>
                            <a href="/ProyectoLenguajesBaseDeDatos/View/auth/login.php"
                                class="btn btn-outline-success btn-sm">Iniciar
                                sesión</a>
                            <a href="/ProyectoLenguajesBaseDeDatos/View/auth/register.php"
                                class="btn btn-outline-secondary btn-sm">Registrarse</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
        <?php
}

function MostrarFooter(string $extraScripts = '')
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
                                <a class="text-decoration-none" href="tel:555-123-4567">555-123-4567</a>
                            </li>
                            <li><i class="fa fa-envelope fa-fw"></i>
                                <a class="text-decoration-none" href="mailto:hola@gamezone.com">hola@gamezone.com</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4 pt-5">
                        <h2 class="h2 text-light border-bottom pb-3 border-light">Productos</h2>
                        <ul class="list-unstyled text-light footer-link-list">
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php?categoria=1">Videojuegos</a></li>
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php?categoria=2">Accesorios</a></li>
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php?categoria=3">Consolas</a></li>
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php?categoria=4">Merchandising</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4 pt-5">
                        <h2 class="h2 text-light border-bottom pb-3 border-light">Información</h2>
                        <ul class="list-unstyled text-light footer-link-list">
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php">Inicio</a>
                            </li>
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php">Tienda</a>
                            </li>
                            <li><a class="text-decoration-none"
                                    href="/ProyectoLenguajesBaseDeDatos/View/shop/contact.php">Contacto</a></li>
                        </ul>
                    </div>
                </div>
                <div class="row text-light mb-4">
                    <div class="col-12 mb-3">
                        <div class="w-100 my-3 border-top border-light"></div>
                    </div>
                    <div class="col-auto me-auto">
                        <ul class="list-inline footer-icons">
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" href="http://facebook.com/" target="_blank">
                                    <i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                            </li>
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" href="https://www.instagram.com/"
                                    target="_blank">
                                    <i class="fab fa-instagram fa-lg fa-fw"></i></a>
                            </li>
                            <li class="list-inline-item border border-light rounded-circle text-center">
                                <a class="text-light text-decoration-none" href="https://twitter.com/" target="_blank">
                                    <i class="fab fa-twitter fa-lg fa-fw"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-auto">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control bg-dark border-light text-light"
                                placeholder="Correo electrónico">
                            <div class="input-group-text btn-success text-light">Suscribirme</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-100 bg-black py-3">
                <div class="container">
                    <p class="text-left text-light mb-0">Copyright &copy; 2026 GameZone</p>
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