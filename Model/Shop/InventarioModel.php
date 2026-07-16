<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shared/UtilitarioModel.php';
 
    function ObtenerTodosLosProductosModel()
    {
        try
        {
            $conn = OpenDB();
 
            $sql = "CALL spObtenerTodosLosProductos()";
            $response = $conn->query($sql);
 
            $datos = [];
            while($fila = $response->fetch_assoc())
            {
                $datos[] = $fila;
            }
 
            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            AddError($e, 'ObtenerTodosLosProductosModel');
            return [];
        }
    }
 
    function ObtenerExistenciaProductoModel($consProducto)
    {
        try
        {
            $conn = OpenDB();
 
            $sql = "CALL spObtenerExistenciaProducto('$consProducto')";
            $response = $conn->query($sql);
 
            $stock = 0;
            if($fila = $response->fetch_assoc())
            {
                $stock = $fila["existencia"];
            }
 
            CloseDB($conn);
            return $stock;
        }
        catch(Exception $e)
        {
            AddError($e, 'ObtenerExistenciaProductoModel');
            return 0;
        }
    }
 
    function RegistrarMovimientoInventarioModel($consProducto, $cantidad, $tipoMovimiento, $observaciones)
    {
        try
        {
            $conn = OpenDB();
 
            $tipoMovimiento = $conn->real_escape_string($tipoMovimiento);
            $observaciones  = $conn->real_escape_string($observaciones);
 
            $sql = "CALL spRegistrarMovimientoInventario(
                        '$consProducto',
                        '$cantidad',
                        '$tipoMovimiento',
                        '$observaciones'
                    )";
 
            $response = $conn->query($sql);
 
            CloseDB($conn);
            return $response;
        }
        catch(Exception $e)
        {
            AddError($e, 'RegistrarMovimientoInventarioModel');
            return false;
        }
    }
 
    function CrearEncabezadoVentaModel($consecutivoUsuario, $montoVentaBrut, $impuestoVentaTot, $montoVentaNet)
    {
        try
        {
            $conn = OpenDB();
 
            $sql = "CALL spCrearEncabezadoVenta(
                        '$consecutivoUsuario',
                        '$montoVentaBrut',
                        '$impuestoVentaTot',
                        '$montoVentaNet'
                    )";
 
            $response = $conn->query($sql);
 
            $consVenta = null;
            if($fila = $response->fetch_assoc())
            {
                $consVenta = $fila["cons_venta"];
            }
 
            CloseDB($conn);
            return $consVenta;
        }
        catch(Exception $e)
        {
            AddError($e, 'CrearEncabezadoVentaModel');
            return null;
        }
    }
 
    function ProcesarLineaVentaInventarioModel($consVenta, $consProducto, $cantidad, $montoLinea, $impuestoLinea, $montoNetoLinea)
    {
        try
        {
            $conn = OpenDB();
 
            $sql = "CALL spProcesarLineaVentaInventario(
                        '$consVenta',
                        '$consProducto',
                        '$cantidad',
                        '$montoLinea',
                        '$impuestoLinea',
                        '$montoNetoLinea'
                    )";
 
            $response = $conn->query($sql);
 
            CloseDB($conn);
            return $response;
        }
        catch(Exception $e)
        {
            AddError($e, 'ProcesarLineaVentaInventarioModel');
            return false;
        }
    }
?>
