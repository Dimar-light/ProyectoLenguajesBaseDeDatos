<?php
require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Shop/CarritoModel.php';

$usuarioActivo = $_SESSION['usuario'] ?? null;

if ($usuarioActivo !== null) {
    $idUsuario = (int) (
        $usuarioActivo['consecutivo'] ?? 0
    );

    $carrito = $idUsuario > 0
        ? SincronizarCarritoModel($idUsuario)
        : [];
} else {
    unset($_SESSION['carrito']);
    $carrito = [];
}

if (!$usuarioActivo) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php');
    exit;
}

if ($usuarioActivo && !empty($usuarioActivo['requiereCambioContrasenna'])) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php');
    exit;
}

// Calcular totales
$montoVentaBrut = 0;
$impuestoVentaTot = 0;
$montoVentaNet = 0;

foreach ($carrito as $item) {
    $monto = $item['precio'] * $item['cantidad'];
    $impuesto = $monto * 0.13;
    $neto = $monto + $impuesto;

    $montoVentaBrut += $monto;
    $impuestoVentaTot += $impuesto;
    $montoVentaNet += $neto;
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Controller/Shop/ShopController.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutInterno.php';
MostrarHeader([
    'titulo' => 'GameZone | Mi Carrito',
    'navActivo' => 'tienda',
]);
?>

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
        </div>
    </div>
</nav>

<div class="container py-5">

    <h2 class="mb-4"><i class="fas fa-shopping-cart me-2"></i>Mi Carrito</h2>


    <?php if (isset($_SESSION['msg_carrito'])): ?>

        <div class="alert alert-success alert-dismissible fade show">

            <?php
            echo htmlspecialchars(
                $_SESSION['msg_carrito'],
                ENT_QUOTES,
                'UTF-8'
            );

            unset($_SESSION['msg_carrito']);
            ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <?php if (isset($_SESSION['error_carrito'])): ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <?php
            echo htmlspecialchars(
                $_SESSION['error_carrito'],
                ENT_QUOTES,
                'UTF-8'
            );

            unset($_SESSION['error_carrito']);
            ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <?php if (isset($_SESSION['error_venta'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($_SESSION['error_venta'], ENT_QUOTES, 'UTF-8');
            unset($_SESSION['error_venta']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($carrito)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart text-muted" style="font-size:4rem;"></i>
            <h4 class="mt-3 text-muted">Tu carrito está vacío</h4>
            <a href="shop.php" class="btn btn-success mt-3">
                <i class="fas fa-store me-2"></i>Ir a la tienda
            </a>
        </div>
    <?php else: ?>

        <div class="row">

            <!-- Tabla de productos -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Precio</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-center">Subtotal</th>
                                    <th class="text-center">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($carrito as $item): ?>
                                    <tr>
                                        <!-- Imagen + Nombre -->
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?php echo htmlspecialchars(PublicAssetUrl($item['imagen']), ENT_QUOTES, 'UTF-8'); ?>"
                                                    alt="<?php echo htmlspecialchars($item['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>"
                                                    style="width:70px; height:70px; object-fit:cover; border-radius:6px;">
                                                <span class="fw-medium">
                                                    <?php echo htmlspecialchars($item['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?>
                                                </span>
                                            </div>
                                        </td>

                                        <!-- Precio unitario -->
                                        <td class="text-center">
                                            &#x20A1;<?php echo number_format($item['precio'], 2); ?>
                                        </td>

                                        <!-- Cantidad (editable) -->
                                        <td class="text-center">
                                            <form action="/ProyectoLenguajesBaseDeDatos/Controller/Shop/CarritoController.php"
                                                method="POST" class="d-flex align-items-center justify-content-center gap-2">
                                                <?php echo CampoCSRF(); ?>
                                                <input type="hidden" name="cons_producto"
                                                    value="<?php echo $item['cons_producto']; ?>">
                                                <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>"
                                                    min="1" class="form-control form-control-sm text-center"
                                                    style="width:65px;">
                                                <button type="submit" name="btnActualizarCantidad"
                                                    class="btn btn-outline-secondary btn-sm" title="Actualizar">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                            </form>
                                        </td>

                                        <!-- Subtotal línea -->
                                        <td class="text-center fw-bold text-success">
                                            &#x20A1;<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                                        </td>

                                        <!-- Eliminar -->
                                        <td class="text-center">
                                            <form action="/ProyectoLenguajesBaseDeDatos/Controller/Shop/CarritoController.php"
                                                method="POST">
                                                <?php echo CampoCSRF(); ?>
                                                <input type="hidden" name="cons_producto"
                                                    value="<?php echo $item['cons_producto']; ?>">
                                                <button type="submit" name="btnEliminarProducto"
                                                    class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Vaciar carrito -->
                <form action="/ProyectoLenguajesBaseDeDatos/Controller/Shop/CarritoController.php" method="POST"
                    class="mb-4">
                    <?php echo CampoCSRF(); ?>
                    <button type="submit" name="btnVaciarCarrito" class="btn btn-outline-danger btn-sm"
                        onclick="return confirm('¿Seguro que deseas vaciar el carrito?')">
                        <i class="fas fa-trash me-1"></i>Vaciar carrito
                    </button>
                    <a href="shop.php" class="btn btn-outline-secondary btn-sm ms-2">
                        <i class="fas fa-arrow-left me-1"></i>Seguir comprando
                    </a>
                </form>
            </div>

            <!-- Resumen de compra -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <strong><i class="fas fa-receipt me-2"></i>Resumen de la compra</strong>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>&#x20A1;<?php echo number_format($montoVentaBrut, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Impuesto (13%):</span>
                            <span>&#x20A1;<?php echo number_format($impuestoVentaTot, 2); ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5 text-success mb-4">
                            <span>Total:</span>
                            <span>&#x20A1;<?php echo number_format($montoVentaNet, 2); ?></span>
                        </div>

                        <!-- Confirmar compra -->
                        <form action="/ProyectoLenguajesBaseDeDatos/Controller/Shop/VentaController.php" method="POST">
                            <?php echo CampoCSRF(); ?>
                            <button type="submit" name="btnProcesarCompra" class="btn btn-success w-100 btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Confirmar compra
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    <?php endif; ?>
</div>

<?php MostrarFooter(); ?>