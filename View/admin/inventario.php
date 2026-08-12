<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']['consecutivoRol']) || $_SESSION['usuario']['consecutivoRol'] != 1) {
    header("Location: /AvanzadaWebProyecto/View/shop/index.php");
    exit();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/View/layouts/LayoutInterno.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Controller/Inventory/InventarioController.php';

$listaProductos = $productos;

MostrarHeader([
    'titulo' => 'GameZone | Control de inventario',
    'navActivo' => 'inventario',
]);
?>

<div class="container mt-4">
    <h2 class="mb-4"><i class="fa fa-boxes"></i> Control de Inventario</h2>

    <?php if (isset($_SESSION['msg_inventario'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['msg_inventario'];
        unset($_SESSION['msg_inventario']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_inventario'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_inventario'];
        unset($_SESSION['error_inventario']); ?>
        </div>
    <?php endif; ?>

    <!-- Formulario para Registrar Entradas y Salidas -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white"><strong>Registrar Movimiento manual</strong></div>
        <div class="card-body">
            <form action="/AvanzadaWebProyecto/Controller/Inventory/InventarioController.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Seleccionar Producto</label>
                        <select name="cons_producto" class="form-select" required>
                            <option value="">-- Seleccione un artículo --</option>
                            <?php foreach ($listaProductos as $prod): ?>
                                <option value="<?php echo $prod['cons_producto']; ?>">
                                    <?php echo $prod['nombre_producto']; ?> (Stock actual:
                                    <?php echo $prod['existencia']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tipo de Acción</label>
                        <select name="tipo_movimiento" class="form-select" required>
                            <option value="entrada">Entrada (+)</option>
                            <option value="salida">Salida (-)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cantidad" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Observaciones / Notas</label>
                        <input type="text" name="observaciones" class="form-control" placeholder="Ej: Ajuste por rotura"
                            required>
                    </div>
                </div>
                <button type="submit" name="btnRegistrarMovimiento" class="btn btn-primary mt-3">Guardar Movimiento</button>
            </form>
        </div>
    </div>

    <!-- Productos en estado crítico de stock -->
    <?php if (!empty($productosCriticos)): ?>
    <div class="card mb-4 shadow-sm border-danger">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <strong><i class="fa fa-exclamation-triangle me-2"></i>Productos en stock crítico</strong>
            <span class="badge bg-light text-danger"><?php echo count($productosCriticos); ?></span>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th class="text-center">Existencia Min</th>
                        <th class="text-center">Existencia Actual</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productosCriticos as $prod): ?>
                        <tr>
                            <td><?php echo $prod['nombre_producto']; ?></td>
                            <td><?php echo $prod['nombre_categoria']; ?></td>
                            <td class="text-center"><?php echo $prod['existenciaMin']; ?></td>
                            <td class="text-center">
                                <span class="badge bg-danger"><?php echo $prod['existencia']; ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tabla Informativa de existencias -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white"><strong>Criterio: Cantidad Disponible por Producto</strong>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Detalle</th>
                        <th class="text-center">Existencia Min</th>
                        <th class="text-center">Existencia Disponible</th>
                        <th class="text-center">Existencia Max</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaProductos as $prod): ?>
                        <tr>
                            <td><?php echo $prod['cons_producto']; ?></td>
                            <td><?php echo $prod['nombre_producto']; ?></td>
                            <td><?php echo $prod['nombre_categoria']; ?></td>
                            <td class="small">
                                <?php if (!empty($prod['plataforma'])): ?>
                                    <div><strong>Plataforma:</strong> <?php echo htmlspecialchars($prod['plataforma'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php if (!empty($prod['genero'])): ?>
                                        <div><strong>Género:</strong> <?php echo htmlspecialchars($prod['genero'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($prod['clasificacion_edad'])): ?>
                                        <div><strong>Clasificación:</strong> <?php echo htmlspecialchars($prod['clasificacion_edad'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div><strong>Categoría:</strong> <?php echo htmlspecialchars($prod['nombre_categoria'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php if (!empty($prod['descripcion_producto'])): ?>
                                        <div><strong>Specs:</strong> <?php echo htmlspecialchars($prod['descripcion_producto'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo $prod['existenciaMin']; ?></td>
                            <td class="text-center fw-bold">
                                <?php if ($prod['existencia'] <= $prod['existenciaMin']): ?>
                                    <span class="badge bg-danger"><?php echo $prod['existencia']; ?> (Faltante)</span>
                                <?php elseif ($prod['existencia'] >= $prod['existenciaMax']): ?>
                                    <span class="badge bg-warning text-dark"><?php echo $prod['existencia']; ?> (Sobre
                                        stock)</span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?php echo $prod['existencia']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo $prod['existenciaMax']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php

MostrarFooter();
?>