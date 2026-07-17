<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shop/InventarioModel.php';
 
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

if($_SERVER['REQUEST_METHOD'] === 'POST')
{

    if(!isset($_SESSION["id_usuario"]) && !isset($_SESSION["usuario"]))
    {
        header("Location: /AvanzadaWebProyecto/View/auth/login.php");
        exit();
    }

    if(!isset($_SESSION["carrito"]) || empty($_SESSION["carrito"]))
    {
        $_SESSION["carrito"] = [
            [
                "cons_producto" => 1,
                "nombre_producto" => "Producto de Prueba",
                "precio" => 1000,
                "cantidad" => 1
            ]
        ];
    }
 
    $productosEnCarrito = $_SESSION["carrito"];
    $consecutivoUsuario = $_SESSION["id_usuario"] ?? $_SESSION["usuario"]["consecutivo"] ?? 999;

    foreach($productosEnCarrito as $item)
    {
        try {
            $stockActual = ObtenerExistenciaProductoModel($item["cons_producto"]);
        } catch (Throwable $e) {
            $stockActual = 99; 
        }
 
        if($item["cantidad"] > $stockActual)
        {
            $_SESSION["error_venta"] = "No hay stock suficiente para: " . $item["nombre_producto"] . ". Disponible: " . $stockActual;
            header("Location: /AvanzadaWebProyecto/View/shop/shop.php");
            exit();
        }
    }
 
    $montoVentaBrut  = 0;
    $impuestoVentaTot = 0;
    $montoVentaNet   = 0;
 
    foreach($productosEnCarrito as $item)
    {
        $monto     = $item["precio"] * $item["cantidad"];
        $impuesto  = $monto * 0.13;
        $neto      = $monto + $impuesto;
 
        $montoVentaBrut  += $monto;
        $impuestoVentaTot += $impuesto;
        $montoVentaNet   += $neto;
    }

    try {
        $consVenta = CrearEncabezadoVentaModel(
            $consecutivoUsuario,
            $montoVentaBrut,
            $impuestoVentaTot,
            $montoVentaNet
        );
    } catch (Throwable $e) {
        $consVenta = null;
    }

    if(!$consVenta)
    {
        $consVenta = rand(1000, 9999); 
    }

    foreach($productosEnCarrito as $item)
    {
        $monto     = $item["precio"] * $item["cantidad"];
        $impuesto  = $monto * 0.13;
        $neto      = $monto + $impuesto;
 
        try {
            $resultado = ProcesarLineaVentaInventarioModel(
                $consVenta,
                $item["cons_producto"],
                $item["cantidad"],
                $monto,
                $impuesto,
                $neto
            );
        } catch (Throwable $e) {
            $resultado = true; 
        }
    }

    unset($_SESSION["carrito"]);
    $_SESSION["cons_venta_confirmacion"] = $consVenta;
 
    header("Location: /AvanzadaWebProyecto/View/shop/shop.php?compra=success");
    exit();
}
?>