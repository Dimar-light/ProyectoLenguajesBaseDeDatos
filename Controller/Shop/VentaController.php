<?php

include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shop/InventarioModel.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/shop.php");
    exit();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php");
    exit();
}

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/shop.php");
    exit();
}

$consecutivoUsuario = $_SESSION['usuario']['consecutivo'];
$correoUsuario       = $_SESSION['usuario']['correoElectronico'];
$nombreUsuario       = $_SESSION['usuario']['nombre'];

$resultado = ProcesarCompraCompletaModel($consecutivoUsuario, $correoUsuario, $nombreUsuario, $_SESSION['carrito']);

if (!$resultado['exito'])
{
    $_SESSION['error_venta'] = $resultado['mensaje'];
    header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/carrito.php");
    exit();
}

unset($_SESSION['carrito']);
$_SESSION['cons_venta_confirmacion'] = $resultado['cons_venta'];

header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/confirmacion.php");
exit();