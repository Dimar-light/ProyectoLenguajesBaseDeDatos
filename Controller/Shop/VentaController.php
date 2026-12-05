<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Shop/InventarioModel.php';
require_once __DIR__ . '/../../Model/Shop/CarritoModel.php';

$rutaBase = '/ProyectoLenguajesBaseDeDatos';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $rutaBase/View/shop/shop.php");
    exit();
}

ValidarTokenCSRF();

if (!isset($_SESSION['usuario'])) {
    header("Location: $rutaBase/View/auth/login.php");
    exit();
}

$consecutivoUsuario = (int)($_SESSION['usuario']['consecutivo'] ?? 0);
$rolUsuario = (int)($_SESSION['usuario']['consecutivoRol'] ?? 0);

if ($consecutivoUsuario <= 0 || $rolUsuario !== 2) {
    http_response_code(403);
    exit('No tiene autorización para realizar compras.');
}

// Procesar compra en Oracle
$resultado = ProcesarCompraCompletaModel($consecutivoUsuario);

if (!$resultado['exito']) {
    $_SESSION['error_venta'] = $resultado['mensaje'];
    SincronizarCarritoModel($consecutivoUsuario);
    header("Location: $rutaBase/View/shop/carrito.php");
    exit();
}

$consVenta = (int)$resultado['cons_venta'];

unset($_SESSION['carrito'], $_SESSION['error_venta']);
$_SESSION['cons_venta_confirmacion'] = $consVenta;

// Enviar comprobante después del commit
$correoEnviado = false;

try {
    require_once __DIR__ . '/../../Model/Shop/ComprobanteModel.php';

    $correoEnviado = EnviarComprobanteVentaModel($consVenta, $consecutivoUsuario);
} catch (Throwable $e) {
    error_log('VentaController - Comprobante: ' . $e->getMessage());
}

$_SESSION['correo_comprobante_enviado'] = $correoEnviado;

header("Location: $rutaBase/View/shop/confirmacion.php");
exit();
