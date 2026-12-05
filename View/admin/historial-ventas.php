<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Controller/Admin/VentaController.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutInterno.php';

    function LimpiarTextoVenta($valor)
    {
        return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
    }

    function FormatoMonedaVenta($monto)
    {
        return '₡' . number_format((float)$monto, 2, ',', '.');
    }

    MostrarHeader([
        'titulo' => 'GameZone | Historial de ventas',
        'navActivo' => 'ventas',
        'extraHead' => '
    <link rel="apple-touch-icon" href="/ProyectoLenguajesBaseDeDatos/public/assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="/ProyectoLenguajesBaseDeDatos/public/assets/img/favicon.ico">',
    ]);
?>

<main class="container py-5">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-receipt me-2 text-success"></i>Historial de ventas
            </h1>
            <p class="text-muted mb-0">
                Consulta global y detallada de las transacciones realizadas en GameZone.
            </p>
        </div>
    </div>

    <?php if($mensajeVentas != ""): ?>
        <div class="alert alert-danger text-center">
            <?php echo LimpiarTextoVenta($mensajeVentas); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <strong>
                <i class="fas fa-filter me-2"></i>Filtros de consulta
            </strong>
        </div>

        <div class="card-body">
            <form action="" method="GET">
                <div class="row g-3">

                    <div class="col-12 col-md-3">
                        <label for="fechaInicio" class="form-label">
                            Fecha inicial
                        </label>

                        <input
                            id="fechaInicio"
                            name="fechaInicio"
                            type="date"
                            class="form-control"
                            value="<?php echo LimpiarTextoVenta($fechaInicio); ?>">
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="fechaFin" class="form-label">
                            Fecha final
                        </label>

                        <input
                            id="fechaFin"
                            name="fechaFin"
                            type="date"
                            class="form-control"
                            value="<?php echo LimpiarTextoVenta($fechaFin); ?>">
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="consecutivoCliente" class="form-label">
                            Cliente
                        </label>

                        <select
                            id="consecutivoCliente"
                            name="consecutivoCliente"
                            class="form-select">

                            <option value="0">Todos los clientes</option>

                            <?php foreach($clientes as $cliente): ?>
                                <option
                                    value="<?php echo (int)$cliente["consecutivo"]; ?>"
                                    <?php
                                        echo $consecutivoCliente == $cliente["consecutivo"]
                                            ? "selected"
                                            : "";
                                    ?>>

                                    <?php
                                        echo LimpiarTextoVenta(
                                            $cliente["nombre"] .
                                            " - " .
                                            $cliente["correoElectronico"]
                                        );
                                    ?>

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="consProducto" class="form-label">
                            Producto
                        </label>

                        <select
                            id="consProducto"
                            name="consProducto"
                            class="form-select">

                            <option value="0">Todos los productos</option>

                            <?php foreach($productosVendidos as $producto): ?>
                                <option
                                    value="<?php echo (int)$producto["cons_producto"]; ?>"
                                    <?php
                                        echo $consProducto == $producto["cons_producto"]
                                            ? "selected"
                                            : "";
                                    ?>>

                                    <?php
                                        echo LimpiarTextoVenta(
                                            $producto["nombre_producto"]
                                        );
                                    ?>

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-search me-2"></i>Consultar ventas
                    </button>

                    <a
                        href="/ProyectoLenguajesBaseDeDatos/View/admin/historial-ventas.php"
                        class="btn btn-outline-secondary">

                        <i class="fas fa-eraser me-2"></i>Limpiar filtros
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm border-success">
                <div class="card-body">
                    <span class="text-muted small">Ventas encontradas</span>

                    <div class="fs-3 fw-bold text-success">
                        <?php echo $cantidadVentas; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <span class="text-muted small">Unidades vendidas</span>

                    <div class="fs-3 fw-bold">
                        <?php echo $cantidadUnidades; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <span class="text-muted small">Subtotal</span>

                    <div class="fs-5 fw-bold">
                        <?php echo FormatoMonedaVenta($montoBruto); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm bg-dark text-white">
                <div class="card-body">
                    <span class="small">Flujo de caja total</span>

                    <div class="fs-5 fw-bold text-success">
                        <?php echo FormatoMonedaVenta($montoNeto); ?>
                    </div>

                    <small>
                        IVA: <?php echo FormatoMonedaVenta($impuestoTotal); ?>
                    </small>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <strong>
                <i class="fas fa-list me-2"></i>Desglose de transacciones
            </strong>

            <span class="badge bg-dark">
                <?php echo count($ventas); ?> línea(s)
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Venta</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">IVA</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(count($ventas) == 0): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No se encontraron ventas con los filtros seleccionados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($ventas as $venta): ?>
                            <tr>
                                <td class="fw-bold">
                                    #<?php echo (int)$venta["cons_venta"]; ?>
                                </td>

                                <td>
                                    <?php
                                        echo date(
                                            'd/m/Y',
                                            strtotime($venta["fec_venta"])
                                        );
                                    ?>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        <?php
                                            echo LimpiarTextoVenta(
                                                $venta["nombre_cliente"]
                                            );
                                        ?>
                                    </div>

                                    <small class="text-muted">
                                        <?php
                                            echo LimpiarTextoVenta(
                                                $venta["correo_cliente"]
                                            );
                                        ?>
                                    </small>
                                </td>

                                <td>
                                    <?php
                                        echo LimpiarTextoVenta(
                                            $venta["nombre_producto"]
                                        );
                                    ?>
                                </td>

                                <td class="text-center">
                                    <?php echo (int)$venta["cantidad"]; ?>
                                </td>

                                <td class="text-end">
                                    <?php
                                        echo FormatoMonedaVenta(
                                            $venta["monto_linea"]
                                        );
                                    ?>
                                </td>

                                <td class="text-end">
                                    <?php
                                        echo FormatoMonedaVenta(
                                            $venta["impuesto_linea"]
                                        );
                                    ?>
                                </td>

                                <td class="text-end fw-bold text-success">
                                    <?php
                                        echo FormatoMonedaVenta(
                                            $venta["monto_neto_linea"]
                                        );
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php
    MostrarFooter();
?>