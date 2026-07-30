<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']['consecutivoRol']) || $_SESSION['usuario']['consecutivoRol'] != 1) {
    header("Location: /AvanzadaWebProyecto/View/shop/index.php");
    exit();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/View/layouts/LayoutInterno.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shop/InventarioModel.php';

$listaProductos = ObtenerTodosLosProductosModel();
$productosCriticos = ObtenerProductosStockCriticoModel();

MostrarHeader();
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

    <!-- Reporte de Stock Crítico -->
    <div class="card mb-4 shadow-sm border-danger">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <strong>Reporte de stock critico</strong>
            <span class="badge bg-light text-danger"><?php echo count($productosCriticos); ?> articulo(s)</span>
        </div>
        <div class="card-body p-0">
            <?php if (count($productosCriticos) === 0): ?>
                <div class="p-4 text-center text-muted">
                    No hay productos activos por debajo o iguales al stock minimo configurado.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Producto</th>
                                <th>Tipo</th>
                                <th>Categoria</th>
                                <th class="text-center">Stock actual</th>
                                <th class="text-center">Stock minimo</th>
                                <th class="text-center">Reposicion sugerida</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productosCriticos as $productoCritico): ?>
                                <tr>
                                    <td><?php echo (int)$productoCritico['cons_producto']; ?></td>
                                    <td><?php echo htmlspecialchars($productoCritico['nombre_producto']); ?></td>
                                    <td><?php echo htmlspecialchars($productoCritico['tipo_producto'] ?? 'Sin clasificar'); ?></td>
                                    <td><?php echo htmlspecialchars($productoCritico['nombre_categoria']); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-danger"><?php echo (int)$productoCritico['existencia']; ?></span>
                                    </td>
                                    <td class="text-center"><?php echo (int)$productoCritico['existenciaMin']; ?></td>
                                    <td class="text-center fw-bold">
                                        <?php echo isset($productoCritico['reposicion_sugerida'])
                                            ? (int)$productoCritico['reposicion_sugerida']
                                            : max(((int)$productoCritico['existenciaMin'] + 1) - (int)$productoCritico['existencia'], 1); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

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
                                    <?php echo $prod['nombre_producto']; ?> (Stock actual: <?php echo $prod['existencia']; ?>)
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
                        <input type="text" name="observaciones" class="form-control" placeholder="Ej: Ajuste por rotura" required>
                    </div>
                </div>
                <button type="submit" name="btnRegistrarMovimiento" class="btn btn-primary mt-3">Guardar Movimiento</button>
            </form>
        </div>
    </div>

    <!-- Tabla Informativa de existencias con Buscador Dinámico (HU 09) -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <strong><i class="fa fa-search"></i> Consulta Dinámica de Existencias (HU 09)</strong>
            <span class="badge bg-dark"><?php echo count($listaProductos); ?> Productos</span>
        </div>
        <div class="card-body border-bottom bg-light">
            <!-- BUSCADOR DINÁMICO EN TIEMPO REAL -->
            <div class="row g-2">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-search"></i></span>
                        <input type="text" id="inputBuscarInventario" class="form-control" placeholder="Buscar por producto, categoría, plataforma, specs...">
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-outline-secondary w-100" onclick="document.getElementById('inputBuscarInventario').value=''; filtrarTabla();">
                        Limpiar Búsqueda
                    </button>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0" id="tablaInventario">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Atributos / Detalles (HU 09)</th>
                        <th class="text-center">Min</th>
                        <th class="text-center">Disponible</th>
                        <th class="text-center">Max</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaProductos as $prod): ?>
                        <tr class="fila-producto">
                            <td><?php echo $prod['cons_producto']; ?></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($prod['nombre_producto']); ?></td>
                            <td><span class="badge bg-outline-secondary text-dark border"><?php echo htmlspecialchars($prod['nombre_categoria']); ?></span></td>
                            
                            <!-- ATRIBUTOS INTELIGENTES SEGÚN EL TIPO DE PRODUCTO -->
                            <td>
                                <?php 
                                    $categoriaLower = strtolower($prod['nombre_categoria'] ?? '');
                                    // Si es videojuego
                                    if (strpos($categoriaLower, 'juego') !== false || strpos($categoriaLower, 'videojuego') !== false): 
                                ?>
                                    <small class="d-block text-muted">
                                        <strong>Plataforma:</strong> <?php echo htmlspecialchars($prod['plataforma'] ?? 'Multiplataforma'); ?><br>
                                        <strong>Género:</strong> <?php echo htmlspecialchars($prod['genero'] ?? 'General'); ?><br>
                                        <strong>Clasificación:</strong> <?php echo htmlspecialchars($prod['clasificacion'] ?? 'TP'); ?>
                                    </small>
                                <?php else: ?>
                                    <!-- Si es Hardware, Consola o Accesorio -->
                                    <small class="d-block text-muted">
                                        <strong>Subcategoría:</strong> <?php echo htmlspecialchars($prod['subcategoria'] ?? $prod['nombre_categoria']); ?><br>
                                        <strong>Specs:</strong> <?php echo htmlspecialchars($prod['especificaciones'] ?? 'N/A'); ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td class="text-center"><?php echo $prod['existenciaMin']; ?></td>
                            <td class="text-center fw-bold">
                                <?php if ($prod['existencia'] <= $prod['existenciaMin']): ?>
                                    <span class="badge bg-danger"><?php echo $prod['existencia']; ?> (Faltante)</span>
                                <?php elseif ($prod['existencia'] >= $prod['existenciaMax']): ?>
                                    <span class="badge bg-warning text-dark"><?php echo $prod['existencia']; ?> (Sobre stock)</span>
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

<!-- JAVASCRIPT PARA FILTRADO EN TIEMPO REAL (CONSULTA DINÁMICA) -->
<script>
function filtrarTabla() {
    let input = document.getElementById("inputBuscarInventario");
    let filter = input.value.toLowerCase();
    let rows = document.querySelectorAll("#tablaInventario tbody tr.fila-producto");

    rows.forEach(function(row) {
        let text = row.textContent.toLowerCase();
        if (text.indexOf(filter) > -1) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}

document.getElementById("inputBuscarInventario").addEventListener("keyup", filtrarTabla);
</script>

<?php
MostrarFooter();
?>