<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../Model/InventarioModel.php';

class VentaController
{
    private $inventarioModel;

    public function __construct()
    {
        $this->inventarioModel = new InventarioModel();
    }

    public function procesarCheckOut()
    {
        if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
            header("Location: ../View/shop.php");
            exit;
        }

        $productosEnCarrito = $_SESSION['carrito'];

        foreach ($productosEnCarrito as $item) {
            $stockActual = $this->inventarioModel->obtenerExistenciaProducto($item['cons_producto']);

            if ($item['cantidad'] > $stockActual) {
                $_SESSION['error_inventario'] = "No hay stock suficiente para el producto ID: " . $item['cons_producto'] . ". Disponible: " . $stockActual;
                header("Location: ../View/shop-single.php");
                exit;
            }
        }

        try {

            $cons_venta = 123;

            foreach ($productosEnCarrito as $item) {
                $monto = $item['precio'];
                $impuesto = $monto * 0.13;
                $neto = $monto + $impuesto;

                $this->inventarioModel->procesarLineaVentaYStock(
                    $cons_venta,
                    $item['cons_producto'],
                    $item['cantidad'],
                    $monto,
                    $impuesto,
                    $neto
                );
            }

            unset($_SESSION['carrito']);
            header("Location: ../View/confirmacion.php");
            exit;

        } catch (Exception $e) {
            if (function_exists('AddError')) {
                AddError($e, "procesarCheckOut");
            }
            $_SESSION['error_inventario'] = "Ocurrió un error inesperado al procesar la compra.";
            header("Location: ../View/shop.php");
            exit;
        }
    }
}