<?php
require_once __DIR__ . '/../../Model/Shared/Session.php';
IniciarSesionSegura();

include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Controller/Shop/ShopController.php';

$categoriasPorNombre = ObtenerMapaCategoriasTienda();
$productosDestacados = array_slice(
    array_values(array_filter(
        ObtenerProductosActivosTienda(),
        static fn(array $producto): bool => (int) ($producto['cons_producto'] ?? 0) > 0
    )),
    0,
    3
);
$usuarioActivo = $_SESSION['usuario'] ?? null;
$usarLayoutInterno = $usuarioActivo !== null;

include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutExterno.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutInterno.php';

if (($_SESSION['usuario']['requiereCambioContrasenna'] ?? 0) == 1) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php');
    exit;
}

if ($usarLayoutInterno) {
    MostrarHeader([
        'titulo' => 'GameZone | Inicio',
        'navActivo' => 'inicio',
    ]);
} else {
    MostrarHeaderExterno([
        'titulo' => 'GameZone | Inicio',
        'navActivo' => 'inicio',
    ]);
}
?>



<!-- Start Banner Hero -->
<div id="template-mo-zay-hero-carousel" class="carousel slide" data-bs-ride="carousel">
    <ol class="carousel-indicators">
        <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="0" class="active"></li>
        <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="1"></li>
        <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="2"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="container">
                <div class="row p-5">
                    <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                        <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/floating-control.png" alt=""
                            style="width: 100%; max-width: 408px; height: auto; max-height: 408px; object-fit: contain;">
                    </div>
                    <div class="col-lg-6 mb-0 d-flex align-items-center">
                        <div class="text-align-left align-self-center">
                            <h1 class="h1 text-success"><b>GameZone</b> Store</h1>
                            <h3 class="h2">Todo para tu setup gamer en un solo lugar</h3>
                            <p>
                                Descubre consolas, videojuegos, headsets, controles y accesorios de alto
                                rendimiento.
                                Equipa tu espacio con productos pensados para competir, disfrutar y llevar cada
                                partida
                                al siguiente nivel con tecnología confiable y diseños modernos.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="container">
                <div class="row p-5">
                    <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                        <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/gaming-headset.png" alt=""
                            style="width: 100%; max-width: 408px; height: auto; max-height: 408px; object-fit: contain;">
                    </div>
                    <div class="col-lg-6 mb-0 d-flex align-items-center">
                        <div class="text-align-left">
                            <h1 class="h1">Audio inmersivo para cada partida</h1>
                            <h3 class="h2">Headsets con sonido preciso y micrófonos claros</h3>
                            <p>
                                Mejora la comunicación con tu escuadra y siente cada detalle del juego con headsets
                                cómodos, potentes y compatibles con PC, PlayStation, Xbox y Nintendo Switch.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="container">
                <div class="row p-5">
                    <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                        <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/mario.png" alt=""
                            style="width: 100%; max-width: 408px; height: auto; max-height: 408px; object-fit: contain;">
                    </div>
                    <div class="col-lg-6 mb-0 d-flex align-items-center">
                        <div class="text-align-left">
                            <h1 class="h1">Control total en cada movimiento</h1>
                            <h3 class="h2">Mandos y periféricos para jugar sin límites</h3>
                            <p>
                                Encuentra controles ergonómicos, teclados mecánicos, mouse gamers y accesorios que
                                responden con precisión en sesiones casuales o competencias intensas.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a class="carousel-control-prev text-decoration-none w-auto ps-3" href="#template-mo-zay-hero-carousel"
        role="button" data-bs-slide="prev">
        <i class="fas fa-chevron-left"></i>
    </a>
    <a class="carousel-control-next text-decoration-none w-auto pe-3" href="#template-mo-zay-hero-carousel"
        role="button" data-bs-slide="next">
        <i class="fas fa-chevron-right"></i>
    </a>
</div>
<!-- End Banner Hero -->


<!-- Categorías destacadas: corresponden al catálogo real de Oracle -->
<section class="container py-5">
    <?php
    // Se admiten ambas formas para coincidir con el nombre registrado en Oracle.
    $categoriaVideojuegos = (int) ($categoriasPorNombre['videojuego']['id']
        ?? $categoriasPorNombre['videojuegos']['id'] ?? 0);
    $categoriaHardware = (int) ($categoriasPorNombre['hardware']['id'] ?? 0);
    $urlVideojuegos = $categoriaVideojuegos > 0
        ? 'shop.php?categoria=' . $categoriaVideojuegos : 'shop.php';
    $urlHardware = $categoriaHardware > 0
        ? 'shop.php?categoria=' . $categoriaHardware : 'shop.php';
    ?>
    <div class="row text-center pt-3">
        <div class="col-lg-6 m-auto">
            <h1 class="h1">Explora GameZone</h1>
            <p>Encuentra videojuegos, hardware y todos los productos disponibles en nuestra tienda.</p>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-md-4 p-4 mt-3 gz-category">
            <a href="<?php echo $urlVideojuegos; ?>">
                <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/category3.jpg"
                     class="rounded-circle img-fluid border" alt="Videojuegos">
            </a>
            <h5 class="text-center mt-3 mb-3">Videojuegos</h5>
            <p class="text-center"><a class="btn btn-success" href="<?php echo $urlVideojuegos; ?>">Ver catálogo</a></p>
        </div>
        <div class="col-12 col-md-4 p-4 mt-3 gz-category">
            <a href="<?php echo $urlHardware; ?>">
                <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/category2.png"
                     class="rounded-circle img-fluid border" alt="Hardware gamer">
            </a>
            <h2 class="h5 text-center mt-3 mb-3">Hardware</h2>
            <p class="text-center"><a class="btn btn-success" href="<?php echo $urlHardware; ?>">Ver catálogo</a></p>
        </div>
        <div class="col-12 col-md-4 p-4 mt-3 gz-category">
            <a href="shop.php">
                <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/category1.png"
                     class="rounded-circle img-fluid border" alt="Todos los productos gamer">
            </a>
            <h2 class="h5 text-center mt-3 mb-3">Ver todo</h2>
            <p class="text-center"><a class="btn btn-success" href="shop.php">Ver catálogo</a></p>
        </div>
    </div>
</section>
<!-- Fin categorías destacadas -->


<!-- Productos destacados obtenidos desde Oracle -->
<section class="bg-light">
    <div class="container py-5">
        <div class="row text-center py-3">
            <div class="col-lg-7 m-auto">
                <h1 class="h1">Productos destacados</h1>
                <p>Descubre algunos de los productos disponibles en GameZone.</p>
            </div>
        </div>

        <?php if (empty($productosDestacados)): ?>
            <div class="alert alert-info text-center" role="status">
                No hay productos destacados disponibles en este momento.
                <a href="shop.php" class="alert-link">Explorar catálogo</a>
            </div>
        <?php else: ?>
            <div class="row justify-content-center">
                <?php foreach ($productosDestacados as $producto): ?>
                    <?php
                    $idProducto = (int) $producto['cons_producto'];
                    $nombreProducto = htmlspecialchars((string) ($producto['nombre_producto'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $descripcionProducto = htmlspecialchars((string) ($producto['descripcion_producto'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $imagenProducto = htmlspecialchars(
                        PublicAssetUrl((string) ($producto['imagen'] ?? '')),
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    $urlDetalle = 'shop-single.php?id=' . $idProducto;
                    ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 gz-featured-card">
                            <a href="<?php echo $urlDetalle; ?>">
                                <img src="<?php echo $imagenProducto; ?>"
                                     class="card-img-top"
                                     alt="<?php echo $nombreProducto; ?>"
                                     loading="lazy">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <a href="<?php echo $urlDetalle; ?>"
                                   class="h3 text-decoration-none text-dark">
                                    <?php echo $nombreProducto; ?>
                                </a>
                                <p class="card-text flex-grow-1"><?php echo $descripcionProducto; ?></p>
                                <p class="text-success fw-bold mb-3">
                                    &#x20A1;<?php echo number_format((float) ($producto['precio'] ?? 0), 2); ?>
                                </p>
                                <a href="<?php echo $urlDetalle; ?>" class="btn btn-success mt-auto">
                                    Ver producto
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<!-- Fin productos destacados -->

<?php
if ($usarLayoutInterno) {
    MostrarFooter();
} else {
    MostrarFooterExterno();
}
?>