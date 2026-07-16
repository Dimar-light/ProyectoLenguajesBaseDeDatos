<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Controller/Admin/ProductoController.php';

    function LimpiarTexto($valor)
    {
        return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Gestión de productos</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="/AvanzadaWebProyecto/public/assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="/AvanzadaWebProyecto/public/assets/img/favicon.ico">

    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/templatemo.css">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="/AvanzadaWebProyecto/public/assets/css/login.css">
</head>

<body class="login-page">

    <nav class="navbar navbar-expand-lg navbar-light shadow">

        <div class="container d-flex justify-content-between align-items-center">

            <a
                class="navbar-brand text-success logo h1 align-self-center"
                href="/AvanzadaWebProyecto/View/shop/index.php">

                GameZone

            </a>

            <div class="navbar align-self-center d-flex gap-2">

                <a
                    href="/AvanzadaWebProyecto/View/shop/index.php"
                    class="btn btn-outline-success">

                    Inicio

                </a>

                <a
                    href="admin-usuarios.php"
                    class="btn btn-outline-primary">

                    Usuarios

                </a>

            </div>

        </div>

    </nav>

    <section class="login-section align-items-start">

        <div class="container">

            <div class="login-card mb-4">

                <h1 class="login-card__title">
                    Gestión de productos
                </h1>

                <p class="login-card__subtitle">
                    Agregar, modificar, activar e inactivar productos.
                </p>

            </div>

            <?php
                if(isset($_POST["Mensaje"]))
                {
                    $tipoMensaje = isset($_POST["TipoMensaje"])
                        ? $_POST["TipoMensaje"]
                        : "danger";

                    echo '<div class="alert alert-' . $tipoMensaje . ' text-center">'
                         . LimpiarTexto($_POST["Mensaje"])
                         . '</div>';
                }
            ?>

            <div class="row g-4">

                <div class="col-12 col-lg-4">

                    <div class="login-card">

                        <?php if($productoEditar != null): ?>

                            <h2 class="h5 fw-bold mb-3">
                                Editar producto
                            </h2>

                            <form action="" method="post">

                                <input
                                    type="hidden"
                                    name="consProducto"
                                    value="<?php echo (int)$productoEditar["cons_producto"]; ?>">

                                <div class="mb-3">

                                    <label
                                        for="nombre"
                                        class="form-label">

                                        Nombre

                                    </label>

                                    <input
                                        id="nombre"
                                        name="nombre"
                                        type="text"
                                        class="form-control"
                                        value="<?php echo LimpiarTexto($productoEditar["nombre_producto"]); ?>"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="descripcion"
                                        class="form-label">

                                        Descripción

                                    </label>

                                    <textarea
                                        id="descripcion"
                                        name="descripcion"
                                        class="form-control"
                                        rows="3"
                                        required><?php echo LimpiarTexto($productoEditar["descripcion_producto"]); ?></textarea>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="imagen"
                                        class="form-label">

                                        Imagen

                                    </label>

                                    <input
                                        id="imagen"
                                        name="imagen"
                                        type="text"
                                        class="form-control"
                                        value="<?php echo LimpiarTexto($productoEditar["imagen"]); ?>"
                                        placeholder="assets/img/shop_01.jpg"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="precio"
                                        class="form-label">

                                        Precio

                                    </label>

                                    <input
                                        id="precio"
                                        name="precio"
                                        type="number"
                                        step="0.01"
                                        min="0.01"
                                        class="form-control"
                                        value="<?php echo LimpiarTexto($productoEditar["precio"]); ?>"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="consCategoria"
                                        class="form-label">

                                        Categoría

                                    </label>

                                    <select
                                        id="consCategoria"
                                        name="consCategoria"
                                        class="form-control"
                                        required>

                                        <option value="">
                                            Seleccione una categoría
                                        </option>

                                        <?php foreach($categorias as $categoria): ?>

                                            <option
                                                value="<?php echo (int)$categoria["cons_categoria"]; ?>"
                                                <?php
                                                    echo (int)$productoEditar["cons_categoria"] == (int)$categoria["cons_categoria"]
                                                        ? "selected"
                                                        : "";
                                                ?>>

                                                <?php echo LimpiarTexto($categoria["nombre_categoria"]); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="tipoProducto"
                                        class="form-label">

                                        Tipo de producto

                                    </label>

                                    <select
                                        id="tipoProducto"
                                        name="tipoProducto"
                                        class="form-control"
                                        required>

                                        <option value="">
                                            Seleccione un tipo
                                        </option>

                                        <option
                                            value="Videojuego"
                                            <?php
                                                echo $productoEditar["tipo_producto"] == "Videojuego"
                                                    ? "selected"
                                                    : "";
                                            ?>>

                                            Videojuego

                                        </option>

                                        <option
                                            value="Hardware"
                                            <?php
                                                echo $productoEditar["tipo_producto"] == "Hardware"
                                                    ? "selected"
                                                    : "";
                                            ?>>

                                            Hardware

                                        </option>

                                    </select>

                                </div>

                                <div class="row">

                                    <div class="col-4 mb-3">

                                        <label
                                            for="existencia"
                                            class="form-label">

                                            Existencia

                                        </label>

                                        <input
                                            id="existencia"
                                            name="existencia"
                                            type="number"
                                            min="0"
                                            class="form-control"
                                            value="<?php echo (int)$productoEditar["existencia"]; ?>"
                                            required>

                                    </div>

                                    <div class="col-4 mb-3">

                                        <label
                                            for="existenciaMin"
                                            class="form-label">

                                            Mín.

                                        </label>

                                        <input
                                            id="existenciaMin"
                                            name="existenciaMin"
                                            type="number"
                                            min="0"
                                            class="form-control"
                                            value="<?php echo (int)$productoEditar["existenciaMin"]; ?>"
                                            required>

                                    </div>

                                    <div class="col-4 mb-3">

                                        <label
                                            for="existenciaMax"
                                            class="form-label">

                                            Máx.

                                        </label>

                                        <input
                                            id="existenciaMax"
                                            name="existenciaMax"
                                            type="number"
                                            min="0"
                                            class="form-control"
                                            value="<?php echo (int)$productoEditar["existenciaMax"]; ?>"
                                            required>

                                    </div>

                                </div>

                                <button
                                    name="btnActualizarProducto"
                                    type="submit"
                                    class="btn btn-success w-100">

                                    Guardar cambios

                                </button>

                                <a
                                    href="admin-productos.php"
                                    class="btn btn-outline-secondary w-100 mt-2">

                                    Cancelar

                                </a>

                            </form>

                        <?php else: ?>

                            <h2 class="h5 fw-bold mb-3">
                                Agregar producto
                            </h2>

                            <form action="" method="post">

                                <div class="mb-3">

                                    <label
                                        for="nombre"
                                        class="form-label">

                                        Nombre

                                    </label>

                                    <input
                                        id="nombre"
                                        name="nombre"
                                        type="text"
                                        class="form-control"
                                        placeholder="Nombre del producto"
                                        value="<?php echo LimpiarTexto($_POST["nombre"] ?? ""); ?>"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="descripcion"
                                        class="form-label">

                                        Descripción

                                    </label>

                                    <textarea
                                        id="descripcion"
                                        name="descripcion"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Descripción del producto"
                                        required><?php echo LimpiarTexto($_POST["descripcion"] ?? ""); ?></textarea>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="imagen"
                                        class="form-label">

                                        Imagen

                                    </label>

                                    <input
                                        id="imagen"
                                        name="imagen"
                                        type="text"
                                        class="form-control"
                                        placeholder="assets/img/shop_01.jpg"
                                        value="<?php echo LimpiarTexto($_POST["imagen"] ?? ""); ?>"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="precio"
                                        class="form-label">

                                        Precio

                                    </label>

                                    <input
                                        id="precio"
                                        name="precio"
                                        type="number"
                                        step="0.01"
                                        min="0.01"
                                        class="form-control"
                                        placeholder="0.00"
                                        value="<?php echo LimpiarTexto($_POST["precio"] ?? ""); ?>"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="consCategoria"
                                        class="form-label">

                                        Categoría

                                    </label>

                                    <select
                                        id="consCategoria"
                                        name="consCategoria"
                                        class="form-control"
                                        required>

                                        <option value="">
                                            Seleccione una categoría
                                        </option>

                                        <?php foreach($categorias as $categoria): ?>

                                            <option
                                                value="<?php echo (int)$categoria["cons_categoria"]; ?>"
                                                <?php
                                                    echo ($_POST["consCategoria"] ?? "") == $categoria["cons_categoria"]
                                                        ? "selected"
                                                        : "";
                                                ?>>

                                                <?php echo LimpiarTexto($categoria["nombre_categoria"]); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="tipoProducto"
                                        class="form-label">

                                        Tipo de producto

                                    </label>

                                    <select
                                        id="tipoProducto"
                                        name="tipoProducto"
                                        class="form-control"
                                        required>

                                        <option value="">
                                            Seleccione un tipo
                                        </option>

                                        <option
                                            value="Videojuego"
                                            <?php
                                                echo ($_POST["tipoProducto"] ?? "") == "Videojuego"
                                                    ? "selected"
                                                    : "";
                                            ?>>

                                            Videojuego

                                        </option>

                                        <option
                                            value="Hardware"
                                            <?php
                                                echo ($_POST["tipoProducto"] ?? "") == "Hardware"
                                                    ? "selected"
                                                    : "";
                                            ?>>

                                            Hardware

                                        </option>

                                    </select>

                                </div>

                                <div class="row">

                                    <div class="col-4 mb-3">

                                        <label
                                            for="existencia"
                                            class="form-label">

                                            Existencia

                                        </label>

                                        <input
                                            id="existencia"
                                            name="existencia"
                                            type="number"
                                            min="0"
                                            class="form-control"
                                            value="<?php echo LimpiarTexto($_POST["existencia"] ?? ""); ?>"
                                            required>

                                    </div>

                                    <div class="col-4 mb-3">

                                        <label
                                            for="existenciaMin"
                                            class="form-label">

                                            Mín.

                                        </label>

                                        <input
                                            id="existenciaMin"
                                            name="existenciaMin"
                                            type="number"
                                            min="0"
                                            class="form-control"
                                            value="<?php echo LimpiarTexto($_POST["existenciaMin"] ?? ""); ?>"
                                            required>

                                    </div>

                                    <div class="col-4 mb-3">

                                        <label
                                            for="existenciaMax"
                                            class="form-label">

                                            Máx.

                                        </label>

                                        <input
                                            id="existenciaMax"
                                            name="existenciaMax"
                                            type="number"
                                            min="0"
                                            class="form-control"
                                            value="<?php echo LimpiarTexto($_POST["existenciaMax"] ?? ""); ?>"
                                            required>

                                    </div>

                                </div>

                                <button
                                    name="btnRegistrarProducto"
                                    type="submit"
                                    class="btn btn-success w-100">

                                    Registrar producto

                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="col-12 col-lg-8">

                    <div class="login-card">

                        <h2 class="h5 fw-bold mb-3">
                            Productos registrados
                        </h2>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>Imagen</th>
                                        <th>Producto</th>
                                        <th>Categoría</th>
                                        <th>Precio</th>
                                        <th>Existencia</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if(count($productos) == 0): ?>

                                        <tr>

                                            <td
                                                colspan="7"
                                                class="text-center text-muted">

                                                No hay productos registrados.

                                            </td>

                                        </tr>

                                    <?php endif; ?>

                                    <?php foreach($productos as $producto): ?>

                                        <tr>

                                            <td>

                                                <?php if($producto["imagen"] != ""): ?>

                                                    <img
                                                        src="<?php echo LimpiarTexto(PublicAssetUrl($producto["imagen"])); ?>"
                                                        alt="Producto"
                                                        style="width:55px; height:55px; object-fit:cover; border-radius:8px;">

                                                <?php else: ?>

                                                    <span class="text-muted">
                                                        Sin imagen
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <td>

                                                <strong>
                                                    <?php echo LimpiarTexto($producto["nombre_producto"]); ?>
                                                </strong>

                                                <br>

                                                <small class="text-muted">
                                                    <?php echo LimpiarTexto($producto["tipo_producto"]); ?>
                                                </small>

                                            </td>

                                            <td>

                                                <?php echo LimpiarTexto($producto["nombre_categoria"]); ?>

                                            </td>

                                            <td>

                                                ₡<?php echo number_format((float)$producto["precio"], 2); ?>

                                            </td>

                                            <td>

                                                <?php echo (int)$producto["existencia"]; ?>

                                                <br>

                                                <small class="text-muted">

                                                    Min: <?php echo (int)$producto["existenciaMin"]; ?>

                                                    |

                                                    Max: <?php echo (int)$producto["existenciaMax"]; ?>

                                                </small>

                                            </td>

                                            <td>

                                                <?php if($producto["estado"] == "Activo"): ?>

                                                    <span class="badge bg-success">
                                                        Activo
                                                    </span>

                                                <?php else: ?>

                                                    <span class="badge bg-secondary">
                                                        Inactivo
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <td class="text-end">

                                                <form
                                                    action=""
                                                    method="post"
                                                    class="d-inline">

                                                    <input
                                                        type="hidden"
                                                        name="consProducto"
                                                        value="<?php echo (int)$producto["cons_producto"]; ?>">

                                                    <button
                                                        name="btnEditarProducto"
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-primary">

                                                        Editar

                                                    </button>

                                                </form>

                                                <?php if($producto["estado"] == "Activo"): ?>

                                                    <form
                                                        action=""
                                                        method="post"
                                                        class="d-inline">

                                                        <input
                                                            type="hidden"
                                                            name="consProducto"
                                                            value="<?php echo (int)$producto["cons_producto"]; ?>">

                                                        <input
                                                            type="hidden"
                                                            name="estado"
                                                            value="Inactivo">

                                                        <button
                                                            name="btnCambiarEstadoProducto"
                                                            type="submit"
                                                            class="btn btn-sm btn-outline-danger">

                                                            Inactivar

                                                        </button>

                                                    </form>

                                                <?php else: ?>

                                                    <form
                                                        action=""
                                                        method="post"
                                                        class="d-inline">

                                                        <input
                                                            type="hidden"
                                                            name="consProducto"
                                                            value="<?php echo (int)$producto["cons_producto"]; ?>">

                                                        <input
                                                            type="hidden"
                                                            name="estado"
                                                            value="Activo">

                                                        <button
                                                            name="btnCambiarEstadoProducto"
                                                            type="submit"
                                                            class="btn btn-sm btn-outline-success">

                                                            Activar

                                                        </button>

                                                    </form>

                                                <?php endif; ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <script src="/AvanzadaWebProyecto/public/assets/js/jquery-1.11.0.min.js"></script>
    <script src="/AvanzadaWebProyecto/public/assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="/AvanzadaWebProyecto/public/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/AvanzadaWebProyecto/public/assets/js/templatemo.js"></script>

</body>

</html>