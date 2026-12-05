
<?php

require_once __DIR__ . '/../../Model/Admin/VentaModel.php';

if(session_status() === PHP_SESSION_NONE)
{
    session_start();
}

// ==========================================
// VALIDAR ACCESO DEL ADMINISTRADOR
// ==========================================

if(
    !isset($_SESSION['usuario']['consecutivoRol']) ||
    (int)$_SESSION['usuario']['consecutivoRol'] !== 1
)
{
    header(
        'Location: /ProyectoLenguajesBaseDeDatos/View/shop/index.php'
    );

    exit();
}

// ==========================================
// VALIDAR FECHAS
// ==========================================

function FechaValida($fecha)
{
    if($fecha === '')
    {
        return true;
    }

    $fechaConvertida = DateTime::createFromFormat(
        'Y-m-d',
        $fecha
    );

    return $fechaConvertida &&
           $fechaConvertida->format('Y-m-d') === $fecha;
}

// ==========================================
// OBTENER FILTROS
// ==========================================

$fechaInicio = trim(
    $_GET['fechaInicio'] ?? ''
);

$fechaFin = trim(
    $_GET['fechaFin'] ?? ''
);

$consecutivoCliente = (int)(
    $_GET['consecutivoCliente'] ?? 0
);

$consProducto = (int)(
    $_GET['consProducto'] ?? 0
);

// ==========================================
// INICIALIZAR VARIABLES
// ==========================================

$mensajeVentas = '';

$clientes = [];
$productosVendidos = [];
$ventas = [];

// ==========================================
// CONSULTAR INFORMACION
// ==========================================

try
{
    $clientes = ConsultarClientesConVentasModel();

    $productosVendidos =
        ConsultarProductosVendidosModel();

    if(
        !FechaValida($fechaInicio) ||
        !FechaValida($fechaFin)
    )
    {
        $mensajeVentas =
            'El rango de fechas contiene valores no válidos.';
    }
    elseif(
        $fechaInicio !== '' &&
        $fechaFin !== '' &&
        $fechaInicio > $fechaFin
    )
    {
        $mensajeVentas =
            'La fecha inicial no puede ser mayor que la fecha final.';
    }
    elseif(
        $consecutivoCliente < 0 ||
        $consProducto < 0
    )
    {
        $mensajeVentas =
            'Los filtros seleccionados no son válidos.';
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
}
catch(Throwable $e)
{
    error_log(
        'VentaController Admin: ' .
        $e->getMessage()
    );

    $mensajeVentas =
        'No fue posible consultar el historial de ventas.';

    $ventas = [];
}

// ==========================================
// CALCULAR INDICADORES
// ==========================================

$ventasUnicas = [];
$cantidadUnidades = 0;
$montoBruto = 0;
$impuestoTotal = 0;
$montoNeto = 0;

foreach($ventas as $venta)
{
    $ventasUnicas[$venta['cons_venta']] = true;

    $cantidadUnidades +=
        (int)$venta['cantidad'];

    $montoBruto +=
        (float)$venta['monto_linea'];

    $impuestoTotal +=
        (float)$venta['impuesto_linea'];

    $montoNeto +=
        (float)$venta['monto_neto_linea'];
}

$cantidadVentas = count($ventasUnicas);

$montoBruto = round($montoBruto, 2);
$impuestoTotal = round($impuestoTotal, 2);
$montoNeto = round($montoNeto, 2);
