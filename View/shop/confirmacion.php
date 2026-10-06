<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuarioActivo = $_SESSION['usuario'] ?? null;

if (!$usuarioActivo) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php');
    exit;
}

$consVenta = $_SESSION['cons_venta_confirmacion'] ?? null;

if (!$consVenta) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/shop/shop.php');
    exit;
}

// Limpiar para que no se pueda volver a ver la misma confirmación recargando
unset($_SESSION['cons_venta_confirmacion']);

require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Controller/Shop/ShopController.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutInterno.php';
MostrarHeader([
    'titulo' => 'GameZone | Compra confirmada',
    'navActivo' => 'tienda',
]);
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">

            <div class="card shadow-sm p-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                </div>
                <h1 class="h3 fw-bold mb-2">¡Compra realizada!</h1>
                <p class="text-muted mb-1">Tu orden fue procesada exitosamente.</p>
                <p class="text-muted mb-4">
                    Número de orden: <strong class="text-success">#<?php echo str_pad($consVenta, 6, '0', STR_PAD_LEFT); ?></strong>
                </p>
                <p class="small text-muted mb-4">
                    Recibirás un correo de confirmación con el detalle de tu compra a
                    <strong><?php echo htmlspecialchars($usuarioActivo['correoElectronico'], ENT_QUOTES, 'UTF-8'); ?></strong>.
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="/ProyectoLenguajesBaseDeDatos/View/shop/shop.php" class="btn btn-success">
                        <i class="fas fa-shopping-bag me-2"></i>Seguir comprando
                    </a>
                    <a href="/ProyectoLenguajesBaseDeDatos/View/shop/index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-2"></i>Ir al inicio
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<?php MostrarFooter(); ?>