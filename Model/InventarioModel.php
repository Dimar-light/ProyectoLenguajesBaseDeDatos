<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/UtilitarioModel.php';

class InventarioModel
{

    public function obtenerTodosLosProductos()
    {
        try {
            $conn = OpenDB();
            $sql = "CALL spObtenerTodosLosProductos()";
            $response = $conn->query($sql);

            $productos = [];
            if ($response) {
                while ($fila = $response->fetch_assoc()) {
                    $productos[] = $fila;
                }
            }
            CloseDB($conn);
            return $productos;
        } catch (Exception $ex) {
            AddError($ex, "obtenerTodosLosProductos");
            return [];
        }
    }
    public function obtenerExistenciaProducto($cons_producto)
    {
        try {
            $conn = OpenDB();
            $sql = "SELECT existencia FROM producto WHERE cons_producto = $cons_producto";
            $response = $conn->query($sql);

            $stock = 0;
            if ($response && $fila = $response->fetch_assoc()) {
                $stock = $fila['existencia'];
            }
            CloseDB($conn);
            return $stock;
        } catch (Exception $ex) {
            AddError($ex, "obtenerExistenciaProducto");
            return 0;
        }
    }

    public function registrarMovimientoInventario($cons_producto, $cantidad, $tipo_movimiento, $observaciones)
    {
        try {
            $conn = OpenDB();

            $obs = $conn->real_escape_string($observaciones);
            $tipo = $conn->real_escape_string($tipo_movimiento);

            $sql = "CALL spRegistrarMovimientoInventario($cons_producto, $cantidad, '$tipo', '$obs')";
            $response = $conn->query($sql);

            CloseDB($conn);
            return true;
        } catch (Exception $ex) {
            AddError($ex, "registrarMovimientoInventario");
            return false;
        }
    }

    public function procesarLineaVentaYStock($cons_venta, $cons_producto, $cantidad, $monto, $impuesto, $neto)
    {
        try {
            $conn = OpenDB();
            $sql = "CALL spProcesarLineaVentaInventario($cons_venta, $cons_producto, $cantidad, $monto, $impuesto, $neto)";
            $response = $conn->query($sql);

            CloseDB($conn);
            return true;
        } catch (Exception $ex) {
            AddError($ex, "procesarLineaVentaYStock");
            return false;
        }
    }
}