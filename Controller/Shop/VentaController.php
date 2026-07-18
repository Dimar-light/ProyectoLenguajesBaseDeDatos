<?php

include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shop/InventarioModel.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /AvanzadaWebProyecto/View/shop/shop.php");
    exit();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: /AvanzadaWebProyecto/View/auth/login.php");
    exit();
}

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header("Location: /AvanzadaWebProyecto/View/shop/shop.php");
    exit();
}

$productosEnCarrito  = $_SESSION['carrito'];
$consecutivoUsuario  = $_SESSION['usuario']['consecutivo'];

// Validar stock de cada producto antes de tocar nada en BD
foreach ($productosEnCarrito as $item)
{
    $stockActual = ObtenerExistenciaProductoModel($item['cons_producto']);

    if ($item['cantidad'] > $stockActual)
    {
        $_SESSION['error_venta'] = "No hay stock suficiente para: " . $item['nombre_producto'] . ". Disponible: " . $stockActual;
        header("Location: /AvanzadaWebProyecto/View/shop/shop.php");
        exit();
    }
}

$montoVentaBrut   = 0;
$impuestoVentaTot = 0;
$montoVentaNet    = 0;

foreach ($productosEnCarrito as $item)
{
    $monto    = $item['precio'] * $item['cantidad'];
    $impuesto = $monto * 0.13;
    $neto     = $monto + $impuesto;

    $montoVentaBrut   += $monto;
    $impuestoVentaTot += $impuesto;
    $montoVentaNet    += $neto;
}

$consVenta = CrearEncabezadoVentaModel(
    $consecutivoUsuario,
    $montoVentaBrut,
    $impuestoVentaTot,
    $montoVentaNet
);

if (!$consVenta)
{
    $_SESSION['error_venta'] = "No se pudo procesar la compra. Por favor intente de nuevo.";
    header("Location: /AvanzadaWebProyecto/View/shop/shop.php");
    exit();
}

foreach ($productosEnCarrito as $item)
{
    $monto    = $item['precio'] * $item['cantidad'];
    $impuesto = $monto * 0.13;
    $neto     = $monto + $impuesto;

    $resultado = ProcesarLineaVentaInventarioModel(
        $consVenta,
        $item['cons_producto'],
        $item['cantidad'],
        $monto,
        $impuesto,
        $neto
    );

    if (!$resultado)
    {
        $_SESSION['error_venta'] = "Error al procesar el producto: " . $item['nombre_producto'];
        header("Location: /AvanzadaWebProyecto/View/shop/shop.php");
        exit();
    }
}

unset($_SESSION['carrito']);
$_SESSION['cons_venta_confirmacion'] = $consVenta;

header("Location: /AvanzadaWebProyecto/View/shop/confirmacion.php");
exit();