<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Controller/Admin/AdminUsuarioController.php';

    function LimpiarTexto($valor)
    {
        return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Gestión de usuarios</title>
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
                    href="admin-productos.php"
                    class="btn btn-outline-primary">

                    Productos

                </a>

            </div>

        </div>

    </nav>

    <section class="login-section align-items-start">

        <div class="container">

            <div class="login-card mb-4">

                <h1 class="login-card__title">
                    Gestión de usuarios
                </h1>

                <p class="login-card__subtitle">
                    Crear, editar, activar y desactivar usuarios del sistema.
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

                        <?php if($usuarioEditar != null): ?>

                            <h2 class="h5 fw-bold mb-3">
                                Editar usuario
                            </h2>

                            <div class="alert alert-info small">
                                Solo se permite editar nombre y rol.
                            </div>

                            <form action="" method="post">

                                <input
                                    type="hidden"
                                    name="consecutivo"
                                    value="<?php echo $usuarioEditar["consecutivo"]; ?>">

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
                                        value="<?php echo LimpiarTexto($usuarioEditar["nombre"]); ?>"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Correo electrónico
                                    </label>

                                    <input
                                        type="email"
                                        class="form-control"
                                        value="<?php echo LimpiarTexto($usuarioEditar["correoElectronico"]); ?>"
                                        disabled>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Teléfono
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="<?php echo LimpiarTexto($usuarioEditar["telefono"]); ?>"
                                        disabled>

                                </div>

                                <div class="mb-4">

                                    <label
                                        for="consecutivoRol"
                                        class="form-label">

                                        Rol

                                    </label>

                                    <select
                                        id="consecutivoRol"
                                        name="consecutivoRol"
                                        class="form-control"
                                        required>

                                        <?php foreach($roles as $rol): ?>

                                            <option
                                                value="<?php echo $rol["consecutivo"]; ?>"
                                                <?php
                                                    echo $usuarioEditar["consecutivoRol"] == $rol["consecutivo"]
                                                        ? "selected"
                                                        : "";
                                                ?>>

                                                <?php echo LimpiarTexto($rol["descripcion"]); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <button
                                    id="btnActualizarUsuario"
                                    name="btnActualizarUsuario"
                                    type="submit"
                                    class="btn btn-success w-100">

                                    Guardar cambios

                                </button>

                                <a
                                    href="admin-usuarios.php"
                                    class="btn btn-outline-secondary w-100 mt-2">

                                    Cancelar

                                </a>

                            </form>

                        <?php else: ?>

                            <h2 class="h5 fw-bold mb-3">
                                Crear usuario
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
                                        placeholder="Nombre completo"
                                        value="<?php echo LimpiarTexto($_POST["nombre"] ?? ""); ?>"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="correoElectronico"
                                        class="form-label">

                                        Correo electrónico

                                    </label>

                                    <input
                                        id="correoElectronico"
                                        name="correoElectronico"
                                        type="email"
                                        class="form-control"
                                        placeholder="usuario@correo.com"
                                        value="<?php echo LimpiarTexto($_POST["correoElectronico"] ?? ""); ?>"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="contrasenna"
                                        class="form-label">

                                        Contraseña

                                    </label>

                                    <input
                                        id="contrasenna"
                                        name="contrasenna"
                                        type="password"
                                        class="form-control"
                                        placeholder="Mínimo 8 caracteres"
                                        required>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="telefono"
                                        class="form-label">

                                        Teléfono

                                    </label>

                                    <input
                                        id="telefono"
                                        name="telefono"
                                        type="text"
                                        class="form-control"
                                        placeholder="8888-8888"
                                        value="<?php echo LimpiarTexto($_POST["telefono"] ?? ""); ?>"
                                        required>

                                </div>

                                <div class="mb-4">

                                    <label
                                        for="consecutivoRol"
                                        class="form-label">

                                        Rol

                                    </label>

                                    <select
                                        id="consecutivoRol"
                                        name="consecutivoRol"
                                        class="form-control"
                                        required>

                                        <option value="">
                                            Seleccione un rol
                                        </option>

                                        <?php foreach($roles as $rol): ?>

                                            <option
                                                value="<?php echo $rol["consecutivo"]; ?>"
                                                <?php
                                                    echo ($_POST["consecutivoRol"] ?? "") == $rol["consecutivo"]
                                                        ? "selected"
                                                        : "";
                                                ?>>

                                                <?php echo LimpiarTexto($rol["descripcion"]); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <button
                                    id="btnRegistrarUsuario"
                                    name="btnRegistrarUsuario"
                                    type="submit"
                                    class="btn btn-success w-100">

                                    Crear usuario

                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="col-12 col-lg-8">

                    <div class="login-card">

                        <h2 class="h5 fw-bold mb-3">
                            Usuarios registrados
                        </h2>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Teléfono</th>
                                        <th>Rol</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if(count($usuarios) == 0): ?>

                                        <tr>

                                            <td
                                                colspan="6"
                                                class="text-center text-muted">

                                                No hay usuarios registrados.

                                            </td>

                                        </tr>

                                    <?php endif; ?>

                                    <?php foreach($usuarios as $usuario): ?>

                                        <tr>

                                            <td>

                                                <?php echo LimpiarTexto($usuario["nombre"]); ?>

                                            </td>

                                            <td>

                                                <?php echo LimpiarTexto($usuario["correoElectronico"]); ?>

                                            </td>

                                            <td>

                                                <?php echo LimpiarTexto($usuario["telefono"]); ?>

                                            </td>

                                            <td>

                                                <?php echo LimpiarTexto($usuario["rolDescripcion"]); ?>

                                            </td>

                                            <td>

                                                <?php if($usuario["estado"] == "Activo"): ?>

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
                                                        name="consecutivo"
                                                        value="<?php echo $usuario["consecutivo"]; ?>">

                                                    <button
                                                        name="btnEditarUsuario"
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-primary">

                                                        Editar

                                                    </button>

                                                </form>

                                                <?php if($usuario["estado"] == "Activo"): ?>

                                                    <form
                                                        action=""
                                                        method="post"
                                                        class="d-inline">

                                                        <input
                                                            type="hidden"
                                                            name="consecutivo"
                                                            value="<?php echo $usuario["consecutivo"]; ?>">

                                                        <input
                                                            type="hidden"
                                                            name="estado"
                                                            value="Inactivo">

                                                        <button
                                                            name="btnCambiarEstadoUsuario"
                                                            type="submit"
                                                            class="btn btn-sm btn-outline-danger">

                                                            Desactivar

                                                        </button>

                                                    </form>

                                                <?php else: ?>

                                                    <form
                                                        action=""
                                                        method="post"
                                                        class="d-inline">

                                                        <input
                                                            type="hidden"
                                                            name="consecutivo"
                                                            value="<?php echo $usuario["consecutivo"]; ?>">

                                                        <input
                                                            type="hidden"
                                                            name="estado"
                                                            value="Activo">

                                                        <button
                                                            name="btnCambiarEstadoUsuario"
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