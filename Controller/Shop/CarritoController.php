<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Shop/CarritoModel.php';

$rutaBase = '/ProyectoLenguajesBaseDeDatos';

if (!isset($_SESSION['usuario'])) {
    header("Location: $rutaBase/View/auth/login.php");
    exit();
}

$idUsuario = (int)($_SESSION['usuario']['consecutivo'] ?? 0);

if ($idUsuario <= 0) {
    http_response_code(403);
    exit('Acceso no autorizado.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $rutaBase/View/shop/shop.php");
    exit();
}

ValidarTokenCSRF();

// Obtener datos del formulario
$consProducto = filter_var($_POST['cons_producto'] ?? '', FILTER_VALIDATE_INT);
$cantidad = filter_var($_POST['cantidad'] ?? 1, FILTER_VALIDATE_INT);
$resultado = false;

if (isset($_POST['btnAgregarCarrito'])) {
    if ($consProducto > 0 && $cantidad > 0) {
        $resultado = AgregarCarritoModel($idUsuario, $consProducto, $cantidad);
    }
    if ($resultado) {
        $_SESSION['msg_carrito'] = 'Producto agregado correctamente.';
    } else {
        $_SESSION['error_carrito'] = 'No se pudo agregar el producto. Verifique las existencias.';
    }
} elseif (isset($_POST['btnActualizarCantidad'])) {
    if ($consProducto > 0 && $cantidad > 0) {
        $resultado = ActualizarCarritoModel($idUsuario, $consProducto, $cantidad);
    }
    if ($resultado) {
        $_SESSION['msg_carrito'] = 'Cantidad actualizada correctamente.';
    } else {
        $_SESSION['error_carrito'] = 'No se pudo actualizar la cantidad. Verifique las existencias.';
    }
} elseif (isset($_POST['btnEliminarProducto'])) {
    if ($consProducto > 0) {
        $resultado = EliminarCarritoModel($idUsuario, $consProducto);
    }
    if ($resultado) {
        $_SESSION['msg_carrito'] = 'Producto eliminado del carrito.';
    } else {
        $_SESSION['error_carrito'] = 'No se pudo eliminar el producto.';
    }
} elseif (isset($_POST['btnVaciarCarrito'])) {
    $resultado = VaciarCarritoModel($idUsuario);
    if ($resultado) {
        $_SESSION['msg_carrito'] = 'El carrito se vació correctamente.';
    } else {
        $_SESSION['error_carrito'] = 'No se pudo vaciar el carrito.';
    }
} else {
    header("Location: $rutaBase/View/shop/shop.php");
    exit();
}

// Sincronizar datos con Oracle
SincronizarCarritoModel($idUsuario);

header("Location: $rutaBase/View/shop/carrito.php");
exit();
