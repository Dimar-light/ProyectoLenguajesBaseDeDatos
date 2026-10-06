<?php
session_start();

include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Controller/Shop/ShopController.php';

$categoriasPorNombre = ObtenerMapaCategoriasTienda();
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
                            style="width: 408px; height: 408px; object-fit: contain;">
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
                                al siguiente nivel con tecnologia confiable y diseños modernos.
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
                            style="width: 408px; height: 408px; object-fit: contain;">
                    </div>
                    <div class="col-lg-6 mb-0 d-flex align-items-center">
                        <div class="text-align-left">
                            <h1 class="h1">Audio inmersivo para cada partida</h1>
                            <h3 class="h2">Headsets con sonido preciso y microfonos claros</h3>
                            <p>
                                Mejora la comunicacion con tu escuadra y siente cada detalle del juego con headsets
                                comodos, potentes y compatibles con PC, PlayStation, Xbox y Nintendo Switch.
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
                            style="width: 408px; height: 408px; object-fit: contain;">
                    </div>
                    <div class="col-lg-6 mb-0 d-flex align-items-center">
                        <div class="text-align-left">
                            <h1 class="h1">Control total en cada movimiento</h1>
                            <h3 class="h2">Mandos y perifericos para jugar sin limites</h3>
                            <p>
                                Encuentra controles ergonomicos, teclados mecanicos, mouse gamers y accesorios que
                                responden con precision en sesiones casuales o competencias intensas.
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


<!-- Start Categories of The Month -->
<section class="container py-5">
    <?php
        $categoriaVideojuegos = $categoriasPorNombre['videojuegos']['id'] ?? 0;
        $categoriaAccesorios = $categoriasPorNombre['accesorios']['id'] ?? 0;
        $categoriaConsolas = $categoriasPorNombre['consolas']['id'] ?? 0;
    ?>
    <div class="row text-center pt-3">
        <div class="col-lg-6 m-auto">
            <h1 class="h1">Categorias destacadas</h1>
            <p>
                Selecciona entre nuestras lineas mas buscadas y arma un ecosistema gamer completo con productos
                pensados para rendimiento, comodidad y estilo.
            </p>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-md-4 p-5 mt-3">
            <a href="shop.php<?php echo $categoriaVideojuegos > 0 ? '?categoria=' . $categoriaVideojuegos : ''; ?>"><img
                    src="/ProyectoLenguajesBaseDeDatos/public/assets/img/category3.jpg"
                    class="rounded-circle img-fluid border"></a>
            <h5 class="text-center mt-3 mb-3">Videojuegos</h5>
            <p class="text-center"><a class="btn btn-success"
                    href="shop.php<?php echo $categoriaVideojuegos > 0 ? '?categoria=' . $categoriaVideojuegos : ''; ?>">Ver
                    catalogo</a></p>
        </div>
        <div class="col-12 col-md-4 p-5 mt-3">
            <a href="shop.php<?php echo $categoriaAccesorios > 0 ? '?categoria=' . $categoriaAccesorios : ''; ?>"><img
                    src="/ProyectoLenguajesBaseDeDatos/public/assets/img/category2.jpg"
                    class="rounded-circle img-fluid border"></a>
            <h2 class="h5 text-center mt-3 mb-3">Accesorios</h2>
            <p class="text-center"><a class="btn btn-success"
                    href="shop.php<?php echo $categoriaAccesorios > 0 ? '?categoria=' . $categoriaAccesorios : ''; ?>">Ver
                    catalogo</a></p>
        </div>
        <div class="col-12 col-md-4 p-5 mt-3">
            <a href="shop.php<?php echo $categoriaConsolas > 0 ? '?categoria=' . $categoriaConsolas : ''; ?>"><img
                    src="/ProyectoLenguajesBaseDeDatos/public/assets/img/category1.jpg"
                    class="rounded-circle img-fluid border"></a>
            <h2 class="h5 text-center mt-3 mb-3">Consolas</h2>
            <p class="text-center"><a class="btn btn-success"
                    href="shop.php<?php echo $categoriaConsolas > 0 ? '?categoria=' . $categoriaConsolas : ''; ?>">Ver
                    catalogo</a></p>
        </div>
    </div>
</section>
<!-- End Categories of The Month -->


<!-- Start Featured Product -->
<section class="bg-light">
    <div class="container py-5">
        <div class="row text-center py-3">
            <div class="col-lg-6 m-auto">
                <h1 class="h1">Productos destacados</h1>
                <p>
                    Una seleccion de productos ideales para renovar tu setup, mejorar tu experiencia de juego y
                    mantenerte conectado con lo ultimo en tecnologia gamer.
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100">
                    <a href="shop-single.php">
                        <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/feature_producto_01.jpg" class="card-img-top"
                            alt="...">
                    </a>
                    <div class="card-body">
                        <ul class="list-unstyled d-flex justify-content-between">
                            <li>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-muted fa fa-star"></i>
                                <i class="text-muted fa fa-star"></i>
                            </li>
                            <li class="text-muted text-right">$59.99</li>
                        </ul>
                        <a href="shop-single.php" class="h2 text-decoration-none text-dark">Control inalambrico
                            Pro</a>
                        <p class="card-text">
                            Diseno ergonomico, gatillos sensibles y bateria de larga duracion para partidas fluidas
                            en consola o PC.
                        </p>
                        <p class="text-muted">Resenas (24)</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100">
                    <a href="shop-single.php">
                        <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/feature_producto_02.jpg" class="card-img-top"
                            alt="...">
                    </a>
                    <div class="card-body">
                        <ul class="list-unstyled d-flex justify-content-between">
                            <li>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-muted fa fa-star"></i>
                                <i class="text-muted fa fa-star"></i>
                            </li>
                            <li class="text-muted text-right">$89.99</li>
                        </ul>
                        <a href="shop-single.php" class="h2 text-decoration-none text-dark">Headset surround X7</a>
                        <p class="card-text">
                            Audio envolvente, microfono con cancelacion de ruido y almohadillas acolchadas para
                            sesiones largas.
                        </p>
                        <p class="text-muted">Resenas (48)</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100">
                    <a href="shop-single.php">
                        <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/feature_producto_03.jpg" class="card-img-top"
                            alt="...">
                    </a>
                    <div class="card-body">
                        <ul class="list-unstyled d-flex justify-content-between">
                            <li>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-warning fa fa-star"></i>
                                <i class="text-warning fa fa-star"></i>
                            </li>
                            <li class="text-muted text-right">$129.99</li>
                        </ul>
                        <a href="shop-single.php" class="h2 text-decoration-none text-dark">Teclado mecanico RGB</a>
                        <p class="card-text">
                            Switches rapidos, iluminacion personalizable y estructura resistente para jugar y
                            trabajar con precision.
                        </p>
                        <p class="text-muted">Resenas (74)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Featured Product -->

<?php
if ($usarLayoutInterno) {
    MostrarFooter();
} else {
    MostrarFooterExterno();
}
?>