<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Shop/InventarioModel.php';

// Validar acceso administrativo
if (
    !isset($_SESSION['usuario']) ||
    (int)($_SESSION['usuario']['consecutivoRol'] ?? 0) !== 1
) {
    http_response_code(403);
    exit('Acceso no autorizado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ValidarTokenCSRF();
}

// Registrar movimiento
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnRegistrarMovimiento'])) {
    $consProducto = filter_var($_POST['cons_producto'] ?? '', FILTER_VALIDATE_INT);
    $tipoMovimiento = $_POST['tipo_movimiento'] ?? '';
    $cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT);
    $observaciones = is_string($_POST['observaciones'] ?? null)
        ? trim($_POST['observaciones']) : '';

    if ($consProducto <= 0 || $tipoMovimiento === '' ||
        $cantidad === false || $cantidad <= 0 || $observaciones === '') {
        $_SESSION['error_inventario'] = 'Debe completar todos los campos correctamente.';
    } elseif ($tipoMovimiento !== 'entrada' && $tipoMovimiento !== 'salida') {
        $_SESSION['error_inventario'] = 'Tipo de movimiento no válido.';
    } else {
        if ($tipoMovimiento === 'salida') {
            $stockActual = ObtenerExistenciaProductoModel($consProducto);

            if ($cantidad > $stockActual) {
                $_SESSION['error_inventario'] =
                    'No hay stock suficiente. Existencia actual: ' . $stockActual;
                header('Location: /ProyectoLenguajesBaseDeDatos/View/admin/inventario.php');
                exit();
            }
        }

        $resultado = RegistrarMovimientoInventarioModel(
            $consProducto,
            $cantidad,
            $tipoMovimiento,
            $observaciones
        );

        if ($resultado) {
            $_SESSION['msg_inventario'] = 'El movimiento se registró correctamente.';
        } else {
            $_SESSION['error_inventario'] = 'No se pudo registrar el movimiento. Intente de nuevo.';
        }
    }

    header('Location: /ProyectoLenguajesBaseDeDatos/View/admin/inventario.php');
    exit();
}

// Cargar información del inventario
$productos = ObtenerTodosLosProductosModel();
$productosCriticos = ObtenerProductosStockCriticoModel();
$movimientos = ConsultarMovimientosInventarioModel();
