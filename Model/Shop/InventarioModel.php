<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shared/UtilitarioModel.php';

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

    function ObtenerProductosStockCriticoModel()
    {
        $productos = ObtenerTodosLosProductosModel();

        $productosCriticos = array_filter(
            $productos,
            function($producto)
            {
                $existencia = (int)($producto['existencia'] ?? 0);
                $existenciaMin = (int)($producto['existenciaMin'] ?? 0);
                $estado = trim((string)($producto['estado'] ?? ''));

                return $estado === 'Activo'
                    && $existencia <= $existenciaMin;
            }
        );

        usort(
            $productosCriticos,
            function($productoA, $productoB)
            {
                $faltanteA = ((int)$productoA['existenciaMin'] + 1) - (int)$productoA['existencia'];
                $faltanteB = ((int)$productoB['existenciaMin'] + 1) - (int)$productoB['existencia'];

                if($faltanteA === $faltanteB)
                {
                    return strcmp($productoA['nombre_producto'], $productoB['nombre_producto']);
                }

                return $faltanteB <=> $faltanteA;
            }
        );

        foreach($productosCriticos as &$productoCritico)
        {
            $productoCritico['reposicion_sugerida'] = max(
                ((int)$productoCritico['existenciaMin'] + 1) - (int)$productoCritico['existencia'],
                1
            );
        }
        unset($productoCritico);

        return $productosCriticos;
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
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shared/EmailService.php';

    function ProcesarCompraCompletaModel($consecutivoUsuario, $correoUsuario, $nombreUsuario, array $productosEnCarrito)
    {
        try
        {
            $conn = OpenDB();

            // 1. Validar stock de todos los productos con la misma conexión
            foreach ($productosEnCarrito as $item)
            {
                $sql = "CALL spObtenerExistenciaProducto('" . (int)$item['cons_producto'] . "')";
                $response = $conn->query($sql);

                $stockActual = 0;
                if($fila = $response->fetch_assoc())
                {
                    $stockActual = $fila["existencia"];
                }
                while ($conn->more_results() && $conn->next_result()) {
                    $pending = $conn->store_result();
                    if ($pending instanceof mysqli_result) { $pending->free(); }
                }

                if ($item['cantidad'] > $stockActual)
                {
                    CloseDB($conn);
                    return [
                        'exito'   => false,
                        'mensaje' => "No hay stock suficiente para: " . $item['nombre_producto'] . ". Disponible: " . $stockActual,
                    ];
                }
            }

            // 2. Calcular totales
            $montoVentaBrut   = 0;
            $impuestoVentaTot = 0;
            $montoVentaNet    = 0;
            $lineasVenta      = [];

            foreach ($productosEnCarrito as $item)
            {
                $monto    = $item['precio'] * $item['cantidad'];
                $impuesto = $monto * 0.13;
                $neto     = $monto + $impuesto;

                $montoVentaBrut   += $monto;
                $impuestoVentaTot += $impuesto;
                $montoVentaNet    += $neto;

                $lineasVenta[] = [
                    'nombre_producto'  => $item['nombre_producto'],
                    'cantidad'         => $item['cantidad'],
                    'monto_linea'      => $monto,
                    'impuesto_linea'   => $impuesto,
                    'monto_neto_linea' => $neto,
                ];
            }

            // 3. Crear encabezado de venta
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
            while ($conn->more_results() && $conn->next_result()) {
                $pending = $conn->store_result();
                if ($pending instanceof mysqli_result) { $pending->free(); }
            }

            if (!$consVenta)
            {
                CloseDB($conn);
                return ['exito' => false, 'mensaje' => 'No se pudo crear la venta. Intente de nuevo.'];
            }

            // 4. Procesar cada línea con la misma conexión
            foreach ($productosEnCarrito as $item)
            {
                $monto    = $item['precio'] * $item['cantidad'];
                $impuesto = $monto * 0.13;
                $neto     = $monto + $impuesto;

                $sql = "CALL spProcesarLineaVentaInventario(
                            '$consVenta',
                            '" . (int)$item['cons_producto'] . "',
                            '" . (int)$item['cantidad'] . "',
                            '$monto',
                            '$impuesto',
                            '$neto'
                        )";
                $response = $conn->query($sql);

                while ($conn->more_results() && $conn->next_result()) {
                    $pending = $conn->store_result();
                    if ($pending instanceof mysqli_result) { $pending->free(); }
                }

                if (!$response)
                {
                    CloseDB($conn);
                    return ['exito' => false, 'mensaje' => 'Error al procesar: ' . $item['nombre_producto']];
                }
            }

            CloseDB($conn);

            // 5. Generar y enviar el comprobante de pago por correo (HU07)
            enviarComprobanteCompra(
                $correoUsuario,
                $nombreUsuario,
                (int)$consVenta,
                $lineasVenta,
                $montoVentaBrut,
                $impuestoVentaTot,
                $montoVentaNet
            );

            return ['exito' => true, 'cons_venta' => $consVenta];
        }
        catch(Exception $e)
        {
            if (isset($conn)) { CloseDB($conn); }
            AddError($e, 'ProcesarCompraCompletaModel');
            return ['exito' => false, 'mensaje' => 'Error inesperado al procesar la compra.'];
        }
    }
?>