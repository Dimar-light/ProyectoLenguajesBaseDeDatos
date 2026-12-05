<?php
require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

$usuarioActivo = $_SESSION['usuario'] ?? null;

if ($usuarioActivo && !empty($usuarioActivo['requiereCambioContrasenna'])) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php');
    exit;
}

$nombreUsuario = $usuarioActivo['nombre'] ?? null;
$usarLayoutInterno = $usuarioActivo !== null;

include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Controller/Shop/ShopController.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutExterno.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutInterno.php';

$categoriasPorNombre = ObtenerMapaCategoriasTienda();

// Obtener producto por ID
$consProducto = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($consProducto <= 0) {
    header('Location: shop.php');
    exit;
}

$producto = ObtenerProductoDetalle($consProducto);

if (!$producto) {
    header('Location: shop.php');
    exit;
}

// Productos relacionados (misma categoría)
$todosLosProductos = ObtenerProductosActivosTienda();
$relacionados = ObtenerProductosRelacionados(
    $todosLosProductos,
    (int) ($producto['cons_categoria'] ?? 0),
    $consProducto
);

if ($usarLayoutInterno) {
    MostrarHeader([
        'titulo' => 'GameZone | ' . $producto['nombre_producto'],
        'navActivo' => 'tienda',
        'extraHead' => '
    <link rel="stylesheet" type="text/css" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/slick.min.css">
    <link rel="stylesheet" type="text/css" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/slick-theme.css">',
    ]);
} else {
    MostrarHeaderExterno([
        'titulo' => 'GameZone | ' . $producto['nombre_producto'],
        'navActivo' => 'tienda',
        'extraHead' => '
    <link rel="stylesheet" type="text/css" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/slick.min.css">
    <link rel="stylesheet" type="text/css" href="/ProyectoLenguajesBaseDeDatos/public/assets/css/slick-theme.css">',
    ]);
}
?>
<!-- Breadcrumb -->
<div class="container mt-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-success">Inicio</a></li>
            <li class="breadcrumb-item"><a href="shop.php" class="text-success">Tienda</a></li>
            <li class="breadcrumb-item active">
                <?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?></li>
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
                        style="height:380px; width:100%; object-fit:contain; object-position:center; padding:16px; background:#fff;">
                </div>
            </div>

            <!-- Info del producto -->
            <div class="col-lg-7 mt-4">
                <div class="card">
                    <div class="card-body">

                        <h1 class="h2">
                            <?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?></h1>
                        <p class="h3 py-2 text-success">&#x20A1;<?php echo number_format($producto['precio'], 2); ?></p>

                        <!-- Disponibilidad -->
                        <?php if ((int) $producto['existencia'] <= 0): ?>
                            <span class="badge bg-danger mb-3">Sin stock</span>
                        <?php elseif ((int) $producto['existencia'] <= (int) ($producto['existenciaMin'] ?? 0)): ?>
                            <span class="badge bg-warning text-dark mb-3">Stock bajo — quedan
                                <?php echo $producto['existencia']; ?> unidades</span>
                        <?php else: ?>
                            <span class="badge bg-success mb-3">En stock (<?php echo $producto['existencia']; ?>
                                disponibles)</span>
                        <?php endif; ?>

                        <!-- Detalles específicos de videojuegos -->
                        <ul class="list-unstyled mb-3">
                            <?php if (!empty($producto['tipo_producto'])): ?>
                                <li><strong>Tipo:</strong> <span
                                        class="text-muted"><?php echo htmlspecialchars($producto['tipo_producto'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($producto['plataforma'])): ?>
                                <li><strong>Plataforma:</strong> <span
                                        class="text-muted"><?php echo htmlspecialchars($producto['plataforma'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($producto['genero'])): ?>
                                <li><strong>Género:</strong> <span
                                        class="text-muted"><?php echo htmlspecialchars($producto['genero'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($producto['clasificacion_edad'])): ?>
                                <li><strong>Clasificación:</strong> <span
                                        class="text-muted"><?php echo htmlspecialchars($producto['clasificacion_edad'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($producto['desarrollador'])): ?>
                                <li><strong>Desarrollador:</strong> <span
                                        class="text-muted"><?php echo htmlspecialchars($producto['desarrollador'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($producto['publicador'])): ?>
                                <li><strong>Publicador:</strong> <span
                                        class="text-muted"><?php echo htmlspecialchars($producto['publicador'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <h6>Descripción:</h6>
                        <p class="text-muted">
                            <?php echo htmlspecialchars($producto['descripcion_producto'], ENT_QUOTES, 'UTF-8'); ?></p>

                        <!-- Formulario agregar al carrito -->
                        <?php if ((int) $producto['existencia'] > 0): ?>
                            <?php if ($nombreUsuario): ?>
                                <form action="/ProyectoLenguajesBaseDeDatos/Controller/Shop/CarritoController.php"
                                    method="POST">
                                    <?php echo CampoCSRF(); ?>
                                    <input type="hidden" name="cons_producto" value="<?php echo $producto['cons_producto']; ?>">
                                    <input type="hidden" name="nombre_producto"
                                        value="<?php echo htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="precio" value="<?php echo $producto['precio']; ?>">
                                    <input type="hidden" name="imagen"
                                        value="<?php echo htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <div class="row align-items-center mb-3">
                                        <div class="col-auto">
                                            <label class="fw-bold me-2">Cantidad:</label>
                                        </div>
                                        <div class="col-auto d-flex align-items-center gap-2">
                                            <button type="button" class="btn btn-success btn-sm" id="btn-minus">-</button>
                                            <span class="badge bg-secondary fs-6 px-3" id="var-value">1</span>
                                            <button type="button" class="btn btn-success btn-sm" id="btn-plus">+</button>
                                            <input type="hidden" name="cantidad" id="input-cantidad" value="1">
                                            <input type="hidden" id="stock-disponible"
                                                value="<?php echo (int) $producto['existencia']; ?>">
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
                                    <a href="/ProyectoLenguajesBaseDeDatos/View/auth/login.php"
                                        class="text-success fw-bold">Inicia sesión</a> para agregar este producto al carrito.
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
                                    style="height:180px; width:100%; object-fit:contain; object-position:center; padding:10px; background:#fff;">
                                <div
                                    class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                    <ul class="list-unstyled">
                                        <li><a class="btn btn-success text-white mt-2"
                                                href="shop-single.php?id=<?php echo $rel['cons_producto']; ?>"><i
                                                    class="far fa-eye"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <a href="shop-single.php?id=<?php echo $rel['cons_producto']; ?>"
                                    class="h3 text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($rel['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                                <p class="text-success fw-bold text-center mt-2">
                                    &#x20A1;<?php echo number_format($rel['precio'], 2); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php
$shopSingleScripts = '    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/slick.min.js"></script>
    <script src="/ProyectoLenguajesBaseDeDatos/public/assets/js/shopsingle.js"></script>';

if ($usarLayoutInterno) {
    MostrarFooter($shopSingleScripts);
} else {
    MostrarFooterExterno($shopSingleScripts);
}
?>