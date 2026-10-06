<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shared/UtilitarioModel.php';

    function ConsultarClientesConVentasModel()
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarClientesConVentas()";
            $response = $conn -> query($sql);

            $datos = [];
            while($fila = $response -> fetch_assoc())
            {
                $datos[] = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            AddError($e, 'ConsultarClientesConVentasModel');
            return [];
        }
    }

    function ConsultarProductosVendidosModel()
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarProductosVendidos()";
            $response = $conn -> query($sql);

            $datos = [];
            while($fila = $response -> fetch_assoc())
            {
                $datos[] = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            AddError($e, 'ConsultarProductosVendidosModel');
            return [];
        }
    }

    function ConsultarVentasDetalladasModel(
        $fechaInicio,
        $fechaFin,
        $consecutivoCliente,
        $consProducto
    )
    {
        try
        {
            $conn = OpenDB();

            $fechaInicio = $conn -> real_escape_string($fechaInicio);
            $fechaFin = $conn -> real_escape_string($fechaFin);
            $consecutivoCliente = (int)$consecutivoCliente;
            $consProducto = (int)$consProducto;

            $fechaInicioSQL = $fechaInicio == ""
                ? "NULL"
                : "'$fechaInicio'";

            $fechaFinSQL = $fechaFin == ""
                ? "NULL"
                : "'$fechaFin'";

            $sql = "CALL spConsultarVentasDetalladas(
                        $fechaInicioSQL,
                        $fechaFinSQL,
                        '$consecutivoCliente',
                        '$consProducto'
                    )";

            $response = $conn -> query($sql);

            $datos = [];
            while($fila = $response -> fetch_assoc())
            {
                $datos[] = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            AddError($e, 'ConsultarVentasDetalladasModel');
            return [];
        }
    }
?>