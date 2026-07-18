<?php
session_start();

$usuarioActivo = $_SESSION['usuario'] ?? null;

if ($usuarioActivo && !empty($usuarioActivo['requiereCambioContrasenna'])) {
    header('Location: /AvanzadaWebProyecto/View/auth/cambiar-contrasenna.php');
    exit;
}

$nombreUsuario = $usuarioActivo['nombre'] ?? null;

include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shop/ProductoModel.php';

$categoriasPorNombre = ConsultarMapaCategoriasTiendaModel();

// Obtener producto por ID
$consProducto = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($consProducto <= 0) {
    header('Location: shop.php');
    exit;
}

$producto = ConsultarProductoModel($consProducto);

if (!$producto) {
    header('Location: shop.php');
    exit;
}

// Productos relacionados (misma categoría)
$todosLosProductos = ConsultarProductosActivosModel();
$relacionados = array_filter(
    $todosLosProductos,
    fn($p) => (int)($p['cons_categoria'] ?? 0) === (int)($producto['cons_categoria'] ?? 0)
              && (int)$p['cons_producto'] !== $consProducto
);
$relacionados = array_slice($relacionados, 0, 4);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>GameZone | <?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" href="/AvanzadaWebProyecto/public/assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="/AvanzadaWebProyecto/public/assets/img/favicon.ico">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/templatemo.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/fontawesome.min.css">
    <link rel="stylesheet" type="text/css" href="/AvanzadaWebProyecto/public/assets/css/slick.min.css">
    <link rel="stylesheet" type="text/css" href="/AvanzadaWebProyecto/public/assets/css/slick-theme.css">
</head>
<body>

<!-- Top Nav -->
<nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
    <div class="container text-light">
        <div class="w-100 d-flex justify-content-between">
            <div>
                <i class="fa fa-envelope mx-2"></i>
                <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:hola@gamezone.com">hola@gamezone.com</a>
                <i class="fa fa-phone mx-2"></i>
                <a class="navbar-sm-brand text-light text-decoration-none" href="tel:555-123-4567">555-123-4567</a>
            </div>
            <div>
                <a class="text-light" href="https://fb.com/" target="_blank"><i class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                <a class="text-light" href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram fa-sm fa-fw me-2"></i></a>
                <a class="text-light" href="https://twitter.com/" target="_blank"><i class="fab fa-twitter fa-sm fa-fw me-2"></i></a>
            </div>
        </div>
    </div>
</nav>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">GameZone</a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
            <div class="flex-fill">
                <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link active" href="shop.php">Tienda</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contacto</a></li>
                </ul>
            </div>
            <div class="navbar align-self-center d-flex align-items-center gap-3">
                <?php if ($nombreUsuario): ?>
                    <span class="small text-dark"><?php echo htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?></span>
                    <a class="btn btn-outline-danger btn-sm" href="/AvanzadaWebProyecto/Controller/Auth/LogoutController.php">Cerrar sesión</a>
                <?php else: ?>
                    <a class="btn btn-outline-success btn-sm" href="/AvanzadaWebProyecto/View/auth/login.php">Iniciar sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Breadcrumb -->
<div class="container mt-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-success">Inicio</a></li>
            <li class="breadcrumb-item"><a href="shop.php" class="text-success">Tienda</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?></li>
        </ol>
    </nav>
</div>

<!-- Detalle del producto -->
<section class="bg-light">
    <div class="container pb-5">
        <div class="row">

            <!-- Imagen -->
            <div class="col-lg-5 mt-4">
                <div class="card mb-3">
                    <img class="card-img img-fluid"
                         src="<?php echo htmlspecialchars(PublicAssetUrl($producto['imagen']), ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>"
                         style="height:380px; object-fit:cover;">
                </div>
            </div>

            <!-- Info del producto -->
            <div class="col-lg-7 mt-4">
                <div class="card">
                    <div class="card-body">

                        <h1 class="h2"><?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?></h1>
                        <p class="h3 py-2 text-success">&#x20A1;<?php echo number_format($producto['precio'], 2); ?></p>

                        <!-- Disponibilidad -->
                        <?php if ((int)$producto['existencia'] <= 0): ?>
                            <span class="badge bg-danger mb-3">Sin stock</span>
                        <?php elseif ((int)$producto['existencia'] <= (int)($producto['existenciaMin'] ?? 0)): ?>
                            <span class="badge bg-warning text-dark mb-3">Stock bajo — quedan <?php echo $producto['existencia']; ?> unidades</span>
                        <?php else: ?>
                            <span class="badge bg-success mb-3">En stock (<?php echo $producto['existencia']; ?> disponibles)</span>
                        <?php endif; ?>

                        <!-- Detalles específicos de videojuegos -->
                        <ul class="list-unstyled mb-3">
                            <?php if (!empty($producto['tipo_producto'])): ?>
                                <li><strong>Tipo:</strong> <span class="text-muted"><?php echo htmlspecialchars($producto['tipo_producto'], ENT_QUOTES, 'UTF-8'); ?></span></li>
                            <?php endif; ?>
                            <?php if (!empty($producto['plataforma'])): ?>
                                <li><strong>Plataforma:</strong> <span class="text-muted"><?php echo htmlspecialchars($producto['plataforma'], ENT_QUOTES, 'UTF-8'); ?></span></li>
                            <?php endif; ?>
                            <?php if (!empty($producto['genero'])): ?>
                                <li><strong>Género:</strong> <span class="text-muted"><?php echo htmlspecialchars($producto['genero'], ENT_QUOTES, 'UTF-8'); ?></span></li>
                            <?php endif; ?>
                            <?php if (!empty($producto['clasificacion_edad'])): ?>
                                <li><strong>Clasificación:</strong> <span class="text-muted"><?php echo htmlspecialchars($producto['clasificacion_edad'], ENT_QUOTES, 'UTF-8'); ?></span></li>
                            <?php endif; ?>
                            <?php if (!empty($producto['desarrollador'])): ?>
                                <li><strong>Desarrollador:</strong> <span class="text-muted"><?php echo htmlspecialchars($producto['desarrollador'], ENT_QUOTES, 'UTF-8'); ?></span></li>
                            <?php endif; ?>
                            <?php if (!empty($producto['publicador'])): ?>
                                <li><strong>Publicador:</strong> <span class="text-muted"><?php echo htmlspecialchars($producto['publicador'], ENT_QUOTES, 'UTF-8'); ?></span></li>
                            <?php endif; ?>
                        </ul>

                        <h6>Descripción:</h6>
                        <p class="text-muted"><?php echo htmlspecialchars($producto['descripcion_producto'], ENT_QUOTES, 'UTF-8'); ?></p>

                        <!-- Formulario agregar al carrito -->
                        <?php if ((int)$producto['existencia'] > 0): ?>
                            <?php if ($nombreUsuario): ?>
                                <form action="/AvanzadaWebProyecto/Controller/Shop/CarritoController.php" method="POST">
                                    <input type="hidden" name="cons_producto" value="<?php echo $producto['cons_producto']; ?>">
                                    <input type="hidden" name="nombre_producto" value="<?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="precio" value="<?php echo $producto['precio']; ?>">
                                    <input type="hidden" name="imagen" value="<?php echo htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8'); ?>"
                                    <div class="row align-items-center mb-3">
                                        <div class="col-auto">
                                            <label class="fw-bold me-2">Cantidad:</label>
                                        </div>
                                        <div class="col-auto d-flex align-items-center gap-2">
                                            <button type="button" class="btn btn-success btn-sm" id="btn-minus">-</button>
                                            <span class="badge bg-secondary fs-6 px-3" id="var-value">1</span>
                                            <button type="button" class="btn btn-success btn-sm" id="btn-plus">+</button>
                                            <input type="hidden" name="cantidad" id="input-cantidad" value="1">
                                            <input type="hidden" id="stock-disponible" value="<?php echo (int)$producto['existencia']; ?>">
                                        </div>
                                        <div class="col-auto">
                                            <small class="text-muted">Máx. <?php echo $producto['existencia']; ?></small>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col d-grid">
                                            <button type="submit" name="btnAgregarCarrito" class="btn btn-success btn-lg">
                                                <i class="fas fa-cart-plus me-2"></i>Agregar al carrito
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <a href="/AvanzadaWebProyecto/View/auth/login.php" class="text-success fw-bold">Inicia sesión</a> para agregar este producto al carrito.
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Productos relacionados -->
<?php if (!empty($relacionados)): ?>
<section class="py-5">
    <div class="container">
        <div class="row mb-3">
            <div class="col">
                <h4>Productos relacionados</h4>
            </div>
        </div>
        <div id="carousel-related-product">
            <?php foreach ($relacionados as $rel): ?>
                <div class="p-2 pb-3">
                    <div class="product-wap card rounded-0">
                        <div class="card rounded-0">
                            <img class="card-img rounded-0 img-fluid"
                                 src="<?php echo htmlspecialchars(PublicAssetUrl($rel['imagen']), ENT_QUOTES, 'UTF-8'); ?>"
                                 alt="<?php echo htmlspecialchars($rel['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>"
                                 style="height:180px; object-fit:cover;">
                            <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                <ul class="list-unstyled">
                                    <li><a class="btn btn-success text-white mt-2" href="shop-single.php?id=<?php echo $rel['cons_producto']; ?>"><i class="far fa-eye"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body">
                            <a href="shop-single.php?id=<?php echo $rel['cons_producto']; ?>" class="h3 text-decoration-none text-dark">
                                <?php echo htmlspecialchars($rel['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                            <p class="text-success fw-bold text-center mt-2">&#x20A1;<?php echo number_format($rel['precio'], 2); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Footer -->
<footer class="bg-dark" id="tempaltemo_footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 pt-5">
                <h2 class="h2 text-success border-bottom pb-3 border-light logo">GameZone</h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <li><i class="fas fa-map-marker-alt fa-fw"></i> San José, Costa Rica</li>
                    <li><i class="fa fa-phone fa-fw"></i> <a class="text-decoration-none" href="tel:555-123-4567">555-123-4567</a></li>
                    <li><i class="fa fa-envelope fa-fw"></i> <a class="text-decoration-none" href="mailto:hola@gamezone.com">hola@gamezone.com</a></li>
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
            <div class="col-12 mb-3"><div class="w-100 my-3 border-top border-light"></div></div>
            <div class="col-auto me-auto">
                <ul class="list-inline footer-icons">
                    <li class="list-inline-item border border-light rounded-circle text-center">
                        <a class="text-light text-decoration-none" href="http://facebook.com/" target="_blank"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                    </li>
                    <li class="list-inline-item border border-light rounded-circle text-center">
                        <a class="text-light text-decoration-none" href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                    </li>
                    <li class="list-inline-item border border-light rounded-circle text-center">
                        <a class="text-light text-decoration-none" href="https://twitter.com/" target="_blank"><i class="fab fa-twitter fa-lg fa-fw"></i></a>
                    </li>
                </ul>
            </div>
            <div class="col-auto">
                <div class="input-group mb-2">
                    <input type="text" class="form-control bg-dark border-light text-light" placeholder="Correo electrónico">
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

<script src="/AvanzadaWebProyecto/public/assets/js/jquery-1.11.0.min.js"></script>
<script src="/AvanzadaWebProyecto/public/assets/js/jquery-migrate-1.2.1.min.js"></script>
<script src="/AvanzadaWebProyecto/public/assets/js/bootstrap.bundle.min.js"></script>
<script src="/AvanzadaWebProyecto/public/assets/js/templatemo.js"></script>
<script src="/AvanzadaWebProyecto/public/assets/js/slick.min.js"></script>
<script src="/AvanzadaWebProyecto/public/assets/js/shopsingle.js"></script>

</body>
</html>