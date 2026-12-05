<?php
require_once __DIR__ . '/../../Model/Shared/Session.php';
IniciarSesionSegura();

$usuarioActivo = $_SESSION['usuario'] ?? null;

if ($usuarioActivo && !empty($usuarioActivo['requiereCambioContrasenna'])) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php');
    exit;
}

$nombreUsuario = $usuarioActivo['nombre'] ?? null;

require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutInterno.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Controller/Shop/ShopController.php';

$catalogo = ObtenerCatalogoTienda();
$productos = $catalogo['productos'];
$categorias = $catalogo['categorias'];
$categoriaFiltro = isset($_GET['categoria']) ? (int) $_GET['categoria'] : 0;

MostrarHeader([
    'titulo' => 'GameZone | Catálogo',
    'navActivo' => 'tienda',
]);
?>

<div class="modal fade bg-white" id="templatemo_search" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="w-100 pt-1 mb-5 text-right">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <form action="" method="get" class="modal-content modal-body border-0 p-0">
            <div class="input-group mb-2">
                <input type="text" class="form-control" name="q" placeholder="Buscar videojuegos, headsets, controles...">
                <button type="submit" class="input-group-text bg-success text-light">
                    <i class="fa fa-fw fa-search text-white"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-3">
            <h1 class="h2 pb-4">Categorías</h1>
            <ul class="list-unstyled templatemo-accordion">
                <li class="pb-3">
                    <a class="h3 text-decoration-none <?php echo $categoriaFiltro === 0 ? 'text-success fw-bold' : 'text-dark'; ?>"
                       href="shop.php">Todos los productos</a>
                </li>
                <?php foreach ($categorias as $cat): ?>
                    <li class="pb-3">
                        <a class="h3 text-decoration-none <?php echo $categoriaFiltro === (int) $cat['cons_categoria'] ? 'text-success fw-bold' : 'text-dark'; ?>"
                           href="shop.php?categoria=<?php echo (int) $cat['cons_categoria']; ?>">
                            <?php echo htmlspecialchars($cat['nombre_categoria'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="col-lg-9">
            <div class="row mb-3 align-items-center">
                <div class="col">
                    <?php
                    $categoriaMap = array_column($categorias, 'nombre_categoria', 'cons_categoria');
                    $tituloCat = $categoriaFiltro > 0
                        ? htmlspecialchars($categoriaMap[$categoriaFiltro] ?? 'Productos', ENT_QUOTES, 'UTF-8')
                        : 'Todos los productos';
                    ?>
                    <h2 class="h4 mb-0"><?php echo $tituloCat; ?></h2>
                </div>
            </div>

            <div class="row">
                <?php
                $productosMostrar = $categoriaFiltro > 0
                    ? array_filter($productos, fn($p) => (int) $p['cons_categoria'] === $categoriaFiltro)
                    : $productos;
                ?>
                <?php if (empty($productosMostrar)): ?>
                    <div class="col-12">
                        <div class="alert alert-info">No hay productos disponibles en esta categoría.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($productosMostrar as $producto): ?>
                        <?php
                        $idProducto = (int) $producto['cons_producto'];
                        $nombreProducto = htmlspecialchars($producto['nombre_producto'], ENT_QUOTES, 'UTF-8');
                        $imagenProducto = htmlspecialchars(PublicAssetUrl($producto['imagen'] ?? ''), ENT_QUOTES, 'UTF-8');
                        ?>
                        <div class="col-md-4 mb-4">
                            <div class="card product-wap rounded-0 h-100">
                                <div class="card rounded-0">
                                    <img class="card-img rounded-0 img-fluid"
                                         src="<?php echo $imagenProducto; ?>"
                                         alt="<?php echo $nombreProducto; ?>"
                                         loading="lazy"
                                         style="width:100%; height:220px; object-fit:contain; background-color:#f8f9fa; padding:12px;">
                                    <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                        <ul class="list-unstyled">
                                            <li>
                                                <a class="btn btn-success text-white mt-2"
                                                   href="shop-single.php?id=<?php echo $idProducto; ?>">
                                                    <i class="far fa-eye"></i>
                                                </a>
                                            </li>
                                            <?php if ($nombreUsuario): ?>
                                                <li>
                                                    <a class="btn btn-success text-white mt-2"
                                                       href="shop-single.php?id=<?php echo $idProducto; ?>">
                                                        <i class="fas fa-cart-plus"></i>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <a href="shop-single.php?id=<?php echo $idProducto; ?>"
                                       class="h3 text-decoration-none text-dark">
                                        <?php echo $nombreProducto; ?>
                                    </a>
                                    <p class="text-muted small mt-1 mb-2">
                                        <?php echo htmlspecialchars($producto['nombre_categoria'], ENT_QUOTES, 'UTF-8'); ?>
                                        <?php if (!empty($producto['tipo_producto'])): ?>
                                            &bull; <?php echo htmlspecialchars($producto['tipo_producto'], ENT_QUOTES, 'UTF-8'); ?>
                                        <?php endif; ?>
                                    </p>
                                    <p class="text-success fw-bold mt-auto mb-0 text-center fs-5">
                                        &#x20A1;<?php echo number_format((float) $producto['precio'], 2); ?>
                                    </p>
                                    <?php if ((int) $producto['existencia'] <= 0): ?>
                                        <span class="badge bg-danger mt-1 text-center w-100">Sin stock</span>
                                    <?php elseif ((int) $producto['existencia'] <= (int) ($producto['existenciaMin'] ?? 0)): ?>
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

<?php MostrarFooter(); ?>
