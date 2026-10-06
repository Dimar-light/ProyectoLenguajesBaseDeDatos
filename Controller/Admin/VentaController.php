<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Admin/VentaModel.php';

    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }

    if(
        !isset($_SESSION['usuario']['consecutivoRol']) ||
        $_SESSION['usuario']['consecutivoRol'] != 1
    )
    {
        header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/index.php");
        exit();
    }

    function FechaValida($fecha)
    {
        if($fecha == "")
        {
            return true;
        }

        $fechaConvertida = DateTime::createFromFormat('Y-m-d', $fecha);

        return $fechaConvertida &&
               $fechaConvertida -> format('Y-m-d') == $fecha;
    }

    $fechaInicio = trim($_GET["fechaInicio"] ?? "");
    $fechaFin = trim($_GET["fechaFin"] ?? "");
    $consecutivoCliente = (int)($_GET["consecutivoCliente"] ?? 0);
    $consProducto = (int)($_GET["consProducto"] ?? 0);

    $mensajeVentas = "";
    $clientes = ConsultarClientesConVentasModel();
    $productosVendidos = ConsultarProductosVendidosModel();
    $ventas = [];

    if(!FechaValida($fechaInicio) || !FechaValida($fechaFin))
    {
        $mensajeVentas = "El rango de fechas contiene valores no válidos.";
    }
    else if(
        $fechaInicio != "" &&
        $fechaFin != "" &&
        $fechaInicio > $fechaFin
    )
    {
        $mensajeVentas = "La fecha inicial no puede ser mayor que la fecha final.";
    }
    else
    {
        $ventas = ConsultarVentasDetalladasModel(
            $fechaInicio,
            $fechaFin,
            $consecutivoCliente,
            $consProducto
        );
    }

    $ventasUnicas = [];
    $cantidadUnidades = 0;
    $montoBruto = 0;
    $impuestoTotal = 0;
    $montoNeto = 0;

    foreach($ventas as $venta)
    {
        $ventasUnicas[$venta["cons_venta"]] = true;
        $cantidadUnidades += (int)$venta["cantidad"];
        $montoBruto += (float)$venta["monto_linea"];
        $impuestoTotal += (float)$venta["impuesto_linea"];
        $montoNeto += (float)$venta["monto_neto_linea"];
    }

    $cantidadVentas = count($ventasUnicas);
?>