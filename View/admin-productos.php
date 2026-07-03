<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/*
    comentado mientras se hace el log in.

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "Administrador") {
    header("Location: login.php");
    exit();
}
*/

function AbrirBaseDatos()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $puertos = [3307, 3306];

    foreach ($puertos as $puerto) {
        try {
            $conexion = new mysqli("127.0.0.1", "root", "", "GamezoneDB", $puerto);
            $conexion->set_charset("utf8mb4");
            return $conexion;
        } catch (Exception $e) {
        }
    }

    die("No se pudo conectar a la base de datos GamezoneDB.");
}

function CerrarBaseDatos($conexion)
{
    if ($conexion != null) {
        $conexion->close();
    }
}

function LimpiarTexto($valor)
{
    return htmlspecialchars($valor ?? "", ENT_QUOTES, "UTF-8");
}

function ConsultarCategorias()
{
    try {
        $conexion = AbrirBaseDatos();

        $sql = "SELECT cons_categoria, nombre_categoria
                FROM categoria
                WHERE estado = 'Activo'
                ORDER BY nombre_categoria ASC";

        $resultado = $conexion->query($sql);

        $datos = [];

        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        CerrarBaseDatos($conexion);
        return $datos;

    } catch (Exception $e) {
        return [];
    }
}

function ConsultarProductos()
{
    try {
        $conexion = AbrirBaseDatos();

        $sql = "SELECT
                    p.cons_producto,
                    p.nombre_producto,
                    p.descripcion_producto,
                    p.imagen,
                    p.precio,
                    p.existencia,
                    p.existenciaMin,
                    p.existenciaMax,
                    p.estado,
                    p.tipo_producto,
                    c.nombre_categoria
                FROM producto p
                INNER JOIN categoria c ON p.cons_categoria = c.cons_categoria
                ORDER BY p.cons_producto DESC";

        $resultado = $conexion->query($sql);

        $datos = [];

        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        CerrarBaseDatos($conexion);
        return $datos;

    } catch (Exception $e) {
        return [];
    }
}

function ConsultarProducto($consProducto)
{
    try {
        $conexion = AbrirBaseDatos();

        $sql = "SELECT
                    cons_producto,
                    nombre_producto,
                    descripcion_producto,
                    imagen,
                    precio,
                    existencia,
                    existenciaMin,
                    existenciaMax,
                    estado,
                    cons_categoria,
                    tipo_producto
                FROM producto
                WHERE cons_producto = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $consProducto);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $datos = $resultado->fetch_assoc();

        CerrarBaseDatos($conexion);
        return $datos;

    } catch (Exception $e) {
        return null;
    }
}

function ExisteCategoria($consCategoria)
{
    try {
        $conexion = AbrirBaseDatos();

        $sql = "SELECT COUNT(*) AS Total
                FROM categoria
                WHERE cons_categoria = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $consCategoria);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();

        CerrarBaseDatos($conexion);
        return $fila["Total"] > 0;

    } catch (Exception $e) {
        return false;
    }
}


function ExisteNombreProducto($nombreProducto, $consProducto = 0)
{
    try {
        $conexion = AbrirBaseDatos();

        if ($consProducto > 0) {
            $sql = "SELECT COUNT(*) AS Total
                    FROM producto
                    WHERE LOWER(TRIM(nombre_producto)) = LOWER(TRIM(?))
                    AND cons_producto != ?";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("si", $nombreProducto, $consProducto);
        } else {
            $sql = "SELECT COUNT(*) AS Total
                    FROM producto
                    WHERE LOWER(TRIM(nombre_producto)) = LOWER(TRIM(?))";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("s", $nombreProducto);
        }

        $stmt->execute();

        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();

        CerrarBaseDatos($conexion);
        return $fila["Total"] > 0;

    } catch (Exception $e) {
        return true;
    }
}

function RegistrarProducto($nombre, $descripcion, $imagen, $precio, $existencia, $existenciaMin, $existenciaMax, $consCategoria, $tipoProducto)
{
    try {
        $conexion = AbrirBaseDatos();

        $unidadMedida = "Unidad";

        $sql = "INSERT INTO producto
                    (nombre_producto, descripcion_producto, imagen, precio, unidad_medida, existencia, existenciaMin, existenciaMax, estado, cons_categoria, tipo_producto)
                VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, 'Activo', ?, ?)";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "sssdsiiiis",
            $nombre,
            $descripcion,
            $imagen,
            $precio,
            $unidadMedida,
            $existencia,
            $existenciaMin,
            $existenciaMax,
            $consCategoria,
            $tipoProducto
        );

        $respuesta = $stmt->execute();

        CerrarBaseDatos($conexion);
        return $respuesta;

    } catch (Exception $e) {
        return false;
    }
}

function ActualizarProducto($consProducto, $nombre, $descripcion, $imagen, $precio, $existencia, $existenciaMin, $existenciaMax, $consCategoria, $tipoProducto)
{
    try {
        $conexion = AbrirBaseDatos();

        $sql = "UPDATE producto
                SET nombre_producto = ?,
                    descripcion_producto = ?,
                    imagen = ?,
                    precio = ?,
                    existencia = ?,
                    existenciaMin = ?,
                    existenciaMax = ?,
                    cons_categoria = ?,
                    tipo_producto = ?
                WHERE cons_producto = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "sssdiiiisi",
            $nombre,
            $descripcion,
            $imagen,
            $precio,
            $existencia,
            $existenciaMin,
            $existenciaMax,
            $consCategoria,
            $tipoProducto,
            $consProducto
        );

        $respuesta = $stmt->execute();

        CerrarBaseDatos($conexion);
        return $respuesta;

    } catch (Exception $e) {
        return false;
    }
}

function CambiarEstadoProducto($consProducto, $estado)
{
    try {
        $conexion = AbrirBaseDatos();

        $sql = "UPDATE producto
                SET estado = ?
                WHERE cons_producto = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $estado, $consProducto);

        $respuesta = $stmt->execute();

        CerrarBaseDatos($conexion);
        return $respuesta;

    } catch (Exception $e) {
        return false;
    }
}

$mensajeExito = "";
$mensajeError = "";

if (isset($_POST["btnRegistrarProducto"])) {

    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $imagen = trim($_POST["imagen"] ?? "");
    $precio = (float)($_POST["precio"] ?? 0);
    $existencia = (int)($_POST["existencia"] ?? 0);
    $existenciaMin = (int)($_POST["existenciaMin"] ?? 0);
    $existenciaMax = (int)($_POST["existenciaMax"] ?? 0);
    $consCategoria = (int)($_POST["consCategoria"] ?? 0);
    $tipoProducto = trim($_POST["tipoProducto"] ?? "");

    if ($nombre == "" || $descripcion == "" || $imagen == "" || $consCategoria <= 0 || $tipoProducto == "") {
        $mensajeError = "Debe completar todos los campos.";
    } else if (ExisteNombreProducto($nombre)) {
        $mensajeError = "Ya existe un producto registrado con ese nombre.";
    } else if ($precio <= 0) {
        $mensajeError = "El precio debe ser mayor a cero.";
    } else if ($existencia < 0 || $existenciaMin < 0 || $existenciaMax < 0) {
        $mensajeError = "Las existencias no pueden ser negativas.";
    } else if ($existenciaMin > $existenciaMax) {
        $mensajeError = "La existencia mínima no puede ser mayor que la existencia máxima.";
    } else if ($existencia > $existenciaMax) {
        $mensajeError = "La existencia actual no puede ser mayor que la existencia máxima.";
    } else if (!ExisteCategoria($consCategoria)) {
        $mensajeError = "La categoría seleccionada no existe.";
    } else {
        $respuesta = RegistrarProducto($nombre, $descripcion, $imagen, $precio, $existencia, $existenciaMin, $existenciaMax, $consCategoria, $tipoProducto);

        if ($respuesta) {
            $mensajeExito = "Producto registrado correctamente.";
        } else {
            $mensajeError = "No se pudo registrar el producto.";
        }
    }
}

if (isset($_POST["btnActualizarProducto"])) {

    $consProducto = (int)($_POST["consProducto"] ?? 0);
    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $imagen = trim($_POST["imagen"] ?? "");
    $precio = (float)($_POST["precio"] ?? 0);
    $existencia = (int)($_POST["existencia"] ?? 0);
    $existenciaMin = (int)($_POST["existenciaMin"] ?? 0);
    $existenciaMax = (int)($_POST["existenciaMax"] ?? 0);
    $consCategoria = (int)($_POST["consCategoria"] ?? 0);
    $tipoProducto = trim($_POST["tipoProducto"] ?? "");

    if ($consProducto <= 0 || $nombre == "" || $descripcion == "" || $imagen == "" || $consCategoria <= 0 || $tipoProducto == "") {
        $mensajeError = "Debe completar todos los campos.";
    } else if (ExisteNombreProducto($nombre, $consProducto)) {
        $mensajeError = "Ya existe otro producto registrado con ese nombre.";
    } else if ($precio <= 0) {
        $mensajeError = "El precio debe ser mayor a cero.";
    } else if ($existencia < 0 || $existenciaMin < 0 || $existenciaMax < 0) {
        $mensajeError = "Las existencias no pueden ser negativas.";
    } else if ($existenciaMin > $existenciaMax) {
        $mensajeError = "La existencia mínima no puede ser mayor que la existencia máxima.";
    } else if ($existencia > $existenciaMax) {
        $mensajeError = "La existencia actual no puede ser mayor que la existencia máxima.";
    } else if (!ExisteCategoria($consCategoria)) {
        $mensajeError = "La categoría seleccionada no existe.";
    } else {
        $respuesta = ActualizarProducto($consProducto, $nombre, $descripcion, $imagen, $precio, $existencia, $existenciaMin, $existenciaMax, $consCategoria, $tipoProducto);

        if ($respuesta) {
            $mensajeExito = "Producto actualizado correctamente.";
        } else {
            $mensajeError = "No se pudo actualizar el producto.";
        }
    }
}

if (isset($_POST["btnCambiarEstadoProducto"])) {

    $consProducto = (int)($_POST["consProducto"] ?? 0);
    $estado = $_POST["estado"] ?? "";

    if ($consProducto <= 0 || !in_array($estado, ["Activo", "Inactivo"])) {
        $mensajeError = "Estado no válido.";
    } else {
        $respuesta = CambiarEstadoProducto($consProducto, $estado);

        if ($respuesta) {
            if ($estado == "Activo") {
                $mensajeExito = "Producto activado correctamente.";
            } else {
                $mensajeExito = "Producto inactivado correctamente.";
            }
        } else {
            $mensajeError = "No se pudo cambiar el estado del producto.";
        }
    }
}

$categorias = ConsultarCategorias();
$productos = ConsultarProductos();

$productoEditar = null;

if (isset($_GET["editar"])) {
    $productoEditar = ConsultarProducto((int)$_GET["editar"]);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Gestión de productos</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body class="login-page">

    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">
                GameZone
            </a>

            <div class="navbar align-self-center d-flex gap-2">
                <a href="index.php" class="btn btn-outline-success">Inicio</a>
                <a href="admin-usuarios.php" class="btn btn-outline-primary">Usuarios</a>
            </div>
        </div>
    </nav>

    <section class="login-section align-items-start">
        <div class="container">

            <div class="login-card mb-4">
                <h1 class="login-card__title">Gestión de productos</h1>
                <p class="login-card__subtitle">
                    Agregar, modificar, activar e inactivar productos.
                </p>
            </div>

            <?php if ($mensajeError != "") { ?>
                <div class="alert alert-danger text-center">
                    <?php echo LimpiarTexto($mensajeError); ?>
                </div>
            <?php } ?>

            <?php if ($mensajeExito != "") { ?>
                <div class="alert alert-success text-center">
                    <?php echo LimpiarTexto($mensajeExito); ?>
                </div>
            <?php } ?>

            <div class="row g-4">

                <div class="col-12 col-lg-4">
                    <div class="login-card">

                        <?php if ($productoEditar != null) { ?>

                            <h2 class="h5 fw-bold mb-3">Editar producto</h2>

                            <form action="" method="post">

                                <input type="hidden" name="consProducto"
                                    value="<?php echo (int)$productoEditar["cons_producto"]; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control"
                                        value="<?php echo LimpiarTexto($productoEditar["nombre_producto"]); ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea name="descripcion" class="form-control" rows="3"><?php echo LimpiarTexto($productoEditar["descripcion_producto"]); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Imagen</label>
                                    <input type="text" name="imagen" class="form-control"
                                        value="<?php echo LimpiarTexto($productoEditar["imagen"]); ?>"
                                        placeholder="assets/img/shop_01.jpg">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Precio</label>
                                    <input type="number" step="0.01" min="0.01" name="precio" class="form-control"
                                        value="<?php echo LimpiarTexto($productoEditar["precio"]); ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Categoría</label>
                                    <select name="consCategoria" class="form-control">
                                        <option value="">Seleccione una categoría</option>

                                        <?php foreach ($categorias as $categoria) { ?>
                                            <option value="<?php echo (int)$categoria["cons_categoria"]; ?>"
                                                <?php echo (int)$productoEditar["cons_categoria"] == (int)$categoria["cons_categoria"] ? "selected" : ""; ?>>
                                                <?php echo LimpiarTexto($categoria["nombre_categoria"]); ?>
                                            </option>
                                        <?php } ?>

                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tipo de producto</label>
                                    <select name="tipoProducto" class="form-control">
                                        <option value="">Seleccione un tipo</option>
                                        <option value="Videojuego" <?php echo $productoEditar["tipo_producto"] == "Videojuego" ? "selected" : ""; ?>>
                                            Videojuego
                                        </option>
                                        <option value="Hardware" <?php echo $productoEditar["tipo_producto"] == "Hardware" ? "selected" : ""; ?>>
                                            Hardware
                                        </option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-4 mb-3">
                                        <label class="form-label">Existencia</label>
                                        <input type="number" min="0" name="existencia" class="form-control"
                                            value="<?php echo (int)$productoEditar["existencia"]; ?>">
                                    </div>

                                    <div class="col-4 mb-3">
                                        <label class="form-label">Mín.</label>
                                        <input type="number" min="0" name="existenciaMin" class="form-control"
                                            value="<?php echo (int)$productoEditar["existenciaMin"]; ?>">
                                    </div>

                                    <div class="col-4 mb-3">
                                        <label class="form-label">Máx.</label>
                                        <input type="number" min="0" name="existenciaMax" class="form-control"
                                            value="<?php echo (int)$productoEditar["existenciaMax"]; ?>">
                                    </div>
                                </div>

                                <button type="submit" name="btnActualizarProducto"
                                    class="btn btn-success w-100">
                                    Guardar cambios
                                </button>

                                <a href="admin-productos.php" class="btn btn-outline-secondary w-100 mt-2">
                                    Cancelar
                                </a>

                            </form>

                        <?php } else { ?>

                            <h2 class="h5 fw-bold mb-3">Agregar producto</h2>

                            <form action="" method="post">

                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control"
                                        placeholder="Nombre del producto">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea name="descripcion" class="form-control" rows="3"
                                        placeholder="Descripción del producto"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Imagen</label>
                                    <input type="text" name="imagen" class="form-control"
                                        placeholder="assets/img/shop_01.jpg">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Precio</label>
                                    <input type="number" step="0.01" min="0.01" name="precio" class="form-control"
                                        placeholder="0.00">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Categoría</label>
                                    <select name="consCategoria" class="form-control">
                                        <option value="">Seleccione una categoría</option>

                                        <?php foreach ($categorias as $categoria) { ?>
                                            <option value="<?php echo (int)$categoria["cons_categoria"]; ?>">
                                                <?php echo LimpiarTexto($categoria["nombre_categoria"]); ?>
                                            </option>
                                        <?php } ?>

                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tipo de producto</label>
                                    <select name="tipoProducto" class="form-control">
                                        <option value="">Seleccione un tipo</option>
                                        <option value="Videojuego">Videojuego</option>
                                        <option value="Hardware">Hardware</option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-4 mb-3">
                                        <label class="form-label">Existencia</label>
                                        <input type="number" min="0" name="existencia" class="form-control">
                                    </div>

                                    <div class="col-4 mb-3">
                                        <label class="form-label">Mín.</label>
                                        <input type="number" min="0" name="existenciaMin" class="form-control">
                                    </div>

                                    <div class="col-4 mb-3">
                                        <label class="form-label">Máx.</label>
                                        <input type="number" min="0" name="existenciaMax" class="form-control">
                                    </div>
                                </div>

                                <button type="submit" name="btnRegistrarProducto"
                                    class="btn btn-success w-100">
                                    Registrar producto
                                </button>

                            </form>

                        <?php } ?>

                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="login-card">

                        <h2 class="h5 fw-bold mb-3">Productos registrados</h2>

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

                                    <?php if (count($productos) == 0) { ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                No hay productos registrados.
                                            </td>
                                        </tr>
                                    <?php } ?>

                                    <?php foreach ($productos as $producto) { ?>
                                        <tr>
                                            <td>
                                                <?php if ($producto["imagen"] != "") { ?>
                                                    <img src="<?php echo LimpiarTexto($producto["imagen"]); ?>"
                                                        alt="Producto"
                                                        style="width:55px; height:55px; object-fit:cover; border-radius:8px;">
                                                <?php } else { ?>
                                                    <span class="text-muted">Sin imagen</span>
                                                <?php } ?>
                                            </td>

                                            <td>
                                                <strong><?php echo LimpiarTexto($producto["nombre_producto"]); ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?php echo LimpiarTexto($producto["tipo_producto"]); ?>
                                                </small>
                                            </td>

                                            <td><?php echo LimpiarTexto($producto["nombre_categoria"]); ?></td>

                                            <td>₡<?php echo number_format((float)$producto["precio"], 2); ?></td>

                                            <td>
                                                <?php echo (int)$producto["existencia"]; ?>
                                                <br>
                                                <small class="text-muted">
                                                    Min: <?php echo (int)$producto["existenciaMin"]; ?> |
                                                    Max: <?php echo (int)$producto["existenciaMax"]; ?>
                                                </small>
                                            </td>

                                            <td>
                                                <?php if ($producto["estado"] == "Activo") { ?>
                                                    <span class="badge bg-success">Activo</span>
                                                <?php } else { ?>
                                                    <span class="badge bg-secondary">Inactivo</span>
                                                <?php } ?>
                                            </td>

                                            <td class="text-end">

                                                <a href="admin-productos.php?editar=<?php echo (int)$producto["cons_producto"]; ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Editar
                                                </a>

                                                <?php if ($producto["estado"] == "Activo") { ?>

                                                    <form action="" method="post" class="d-inline">
                                                        <input type="hidden" name="consProducto"
                                                            value="<?php echo (int)$producto["cons_producto"]; ?>">
                                                        <input type="hidden" name="estado" value="Inactivo">

                                                        <button type="submit" name="btnCambiarEstadoProducto"
                                                            class="btn btn-sm btn-outline-danger">
                                                            Inactivar
                                                        </button>
                                                    </form>

                                                <?php } else { ?>

                                                    <form action="" method="post" class="d-inline">
                                                        <input type="hidden" name="consProducto"
                                                            value="<?php echo (int)$producto["cons_producto"]; ?>">
                                                        <input type="hidden" name="estado" value="Activo">

                                                        <button type="submit" name="btnCambiarEstadoProducto"
                                                            class="btn btn-sm btn-outline-success">
                                                            Activar
                                                        </button>
                                                    </form>

                                                <?php } ?>

                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>

</body>

</html>