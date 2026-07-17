<?php
session_start();
 
$usuarioActivo = $_SESSION['usuario'] ?? null;
 
if ($usuarioActivo && !empty($usuarioActivo['requiereCambioContrasenna'])) {
    header('Location: /AvanzadaWebProyecto/View/auth/cambiar-contrasenna.php');
    exit;
}
 
$nombreUsuario = $usuarioActivo['nombre'] ?? null;
$esAdministrador = false;

if($usuarioActivo && $usuarioActivo["consecutivoRol"] == 1)
{
    $esAdministrador = true;
}
 
include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shop/ProductoModel.php';
$productos   = ConsultarProductosActivosModel();
$categorias  = ConsultarCategoriasTiendaModel();
 
$categoriaFiltro = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;
$categoriasPorNombre = ConsultarMapaCategoriasTiendaModel();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Catálogo</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" href="/AvanzadaWebProyecto/public/assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="/AvanzadaWebProyecto/public/assets/img/favicon.ico">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/templatemo.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/fontawesome.min.css">
</head>

<body>

    <!-- Top Nav -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none"
                        href="mailto:hola@gamezone.com">hola@gamezone.com</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:555-123-4567">555-123-4567</a>
                </div>
                <div>
                    <a class="text-light" href="https://fb.com/" target="_blank"><i
                            class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.instagram.com/" target="_blank"><i
                            class="fab fa-instagram fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://twitter.com/" target="_blank"><i
                            class="fab fa-twitter fa-sm fa-fw me-2"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Navbar principal -->
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">GameZone</a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#templatemo_main_nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between"
                id="templatemo_main_nav">
                <div class="flex-fill">
                    <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">

    <li class="nav-item">
        <a class="nav-link" href="index.php">Inicio</a>
    </li>

    <li class="nav-item">
        <a class="nav-link active" href="shop.php">Tienda</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="contact.php">Contacto</a>
    </li>

    <?php if($esAdministrador): ?>

        <li class="nav-item">
            <a
                class="nav-link"
                href="/AvanzadaWebProyecto/View/admin/admin-usuarios.php">
                Usuarios
            </a>
        </li>

        <li class="nav-item">
            <a
                class="nav-link"
                href="/AvanzadaWebProyecto/View/admin/admin-productos.php">
                Productos
            </a>
        </li>

    <?php endif; ?>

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
                    <a class="btn btn-outline-danger btn-sm"
                        href="/AvanzadaWebProyecto/Controller/Auth/LogoutController.php">Cerrar sesión</a>
                    <?php else: ?>
                    <a class="btn btn-outline-success btn-sm" href="/AvanzadaWebProyecto/View/auth/login.php">Iniciar
                        sesión</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Modal búsqueda -->
    <div class="modal fade bg-white" id="templatemo_search" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="w-100 pt-1 mb-5 text-right">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="" method="get" class="modal-content modal-body border-0 p-0">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="q"
                        placeholder="Buscar videojuegos, headsets, controles...">
                    <button type="submit" class="input-group-text bg-success text-light">
                        <i class="fa fa-fw fa-search text-white"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Contenido -->
    <div class="container py-5">
        <div class="row">

            <!-- Sidebar categorías -->
            <div class="col-lg-3">
                <h1 class="h2 pb-4">Categorías</h1>
                <ul class="list-unstyled templatemo-accordion">
                    <li class="pb-3">
                        <a class="h3 text-decoration-none <?php echo $categoriaFiltro === 0 ? 'text-success fw-bold' : 'text-dark'; ?>"
                            href="shop.php">Todos los productos</a>
                    </li>
                    <?php foreach ($categorias as $cat): ?>
                    <li class="pb-3">
                        <a class="h3 text-decoration-none <?php echo $categoriaFiltro === (int)$cat['cons_categoria'] ? 'text-success fw-bold' : 'text-dark'; ?>"
                            href="shop.php?categoria=<?php echo $cat['cons_categoria']; ?>">
                            <?php echo htmlspecialchars($cat['nombre_categoria'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Grid productos -->
            <div class="col-lg-9">
                <div class="row mb-3 align-items-center">
                    <div class="col">
                        <?php
                    $categoriaMap = array_column($categorias, 'nombre_categoria', 'cons_categoria');
                    $tituloCat = $categoriaFiltro > 0 ? htmlspecialchars($categoriaMap[$categoriaFiltro] ?? 'Productos', ENT_QUOTES, 'UTF-8') : 'Todos los productos';
                    ?>
                        <h2 class="h4 mb-0"><?php echo $tituloCat; ?></h2>
                    </div>
                </div>

                <div class="row">
                    <?php
                $productosMostrar = $categoriaFiltro > 0
                    ? array_filter($productos, fn($p) => (int)$p['cons_categoria'] === $categoriaFiltro)
                    : $productos;
 
                if (empty($productosMostrar)):
                ?>
                    <div class="col-12">
                        <div class="alert alert-info">No hay productos disponibles en esta categoría.</div>
                    </div>
                    <?php else: ?>
                    <?php foreach ($productosMostrar as $producto): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-wap rounded-0 h-100">
                            <div class="card rounded-0">
                                <img class="card-img rounded-0 img-fluid"
                                    src="<?php echo htmlspecialchars(PublicAssetUrl($producto['imagen']), ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>"
                                    style="height:220px; object-fit:cover;">
                                <div
                                    class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                    <ul class="list-unstyled">
                                        <li>
                                            <a class="btn btn-success text-white mt-2"
                                                href="shop-single.php?id=<?php echo $producto['cons_producto']; ?>">
                                                <i class="far fa-eye"></i>
                                            </a>
                                        </li>
                                        <?php if ($nombreUsuario): ?>
                                        <li>
                                            <a class="btn btn-success text-white mt-2"
                                                href="shop-single.php?id=<?php echo $producto['cons_producto']; ?>">
                                                <i class="fas fa-cart-plus"></i>
                                            </a>
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <a href="shop-single.php?id=<?php echo $producto['cons_producto']; ?>"
                                    class="h3 text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                                <p class="text-muted small mt-1 mb-2">
                                    <?php echo htmlspecialchars($producto['nombre_categoria'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if (!empty($producto['tipo_producto'])): ?>
                                    &bull;
                                    <?php echo htmlspecialchars($producto['tipo_producto'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php endif; ?>
                                </p>
                                <p class="text-success fw-bold mt-auto mb-0 text-center fs-5">
                                    &#x20A1;<?php echo number_format($producto['precio'], 2); ?>
                                </p>
                                <?php if ((int)$producto['existencia'] <= 0): ?>
                                <span class="badge bg-danger mt-1 text-center w-100">Sin stock</span>
                                <?php elseif ((int)$producto['existencia'] <= (int)($producto['existenciaMin'] ?? 0)): ?>
                                <span class="badge bg-warning text-dark mt-1 text-center w-100">Stock bajo</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer -->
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
                        <?php foreach (['videojuegos', 'accesorios', 'consolas', 'mercancía'] as $nombreCategoriaFooter): ?>
                        <?php
                            $claveFooter = function_exists('mb_strtolower')
                                ? mb_strtolower($nombreCategoriaFooter, 'UTF-8')
                                : strtolower($nombreCategoriaFooter);
                            $idCategoriaFooter = $categoriasPorNombre[$claveFooter]['id'] ?? 0;
                        ?>
                        <?php if ($idCategoriaFooter > 0): ?>
                        <li>
                            <a class="text-decoration-none" href="shop.php?categoria=<?php echo $idCategoriaFooter; ?>">
                                <?php echo htmlspecialchars(ucfirst($nombreCategoriaFooter), ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Información</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="index.php">Inicio</a></li>
                        <li><a class="text-decoration-none" href="shop.php">Tienda</a></li>
                        <li><a class="text-decoration-none" href="contact.php">Contacto</a></li>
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
                            <a class="text-light text-decoration-none" href="http://facebook.com/" target="_blank"><i
                                    class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" href="https://www.instagram.com/"
                                target="_blank"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" href="https://twitter.com/" target="_blank"><i
                                    class="fab fa-twitter fa-lg fa-fw"></i></a>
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
                <div class="row pt-2">
                    <div class="col-12">
                        <p class="text-left text-light">Copyright &copy; 2026 GameZone</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="/AvanzadaWebProyecto/public/assets/js/jquery-1.11.0.min.js"></script>
    <script src="/AvanzadaWebProyecto/public/assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="/AvanzadaWebProyecto/public/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/AvanzadaWebProyecto/public/assets/js/templatemo.js"></script>
</body>

</html>