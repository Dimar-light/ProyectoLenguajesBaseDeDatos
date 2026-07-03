<?php
require_once __DIR__ . '/config/conexion.php';

$mensaje = '';
$error = '';

function limpiarTexto($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

// Obtener roles para el select
$stmtRoles = $pdo->query("SELECT consecutivo, descripcion FROM rol ORDER BY descripcion ASC");
$roles = $stmtRoles->fetchAll();

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    try {
        if ($accion === 'crear') {
            $nombre = trim($_POST['nombre'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $contrasenna = $_POST['contrasenna'] ?? '';
            $telefono = trim($_POST['telefono'] ?? '');
            $consecutivoRol = (int)($_POST['consecutivoRol'] ?? 0);

            if ($nombre === '' || $correo === '' || $contrasenna === '' || $telefono === '' || $consecutivoRol <= 0) {
                throw new Exception('Debe completar todos los campos.');
            }

            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('El correo electrónico no tiene un formato válido.');
            }

            if (strlen($contrasenna) < 8) {
                throw new Exception('La contraseña debe tener mínimo 8 caracteres.');
            }

            // Validar correo único
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuario WHERE correoElectronico = ?");
            $stmt->execute([$correo]);

            if ((int)$stmt->fetchColumn() > 0) {
                throw new Exception('El correo ya existe en el sistema.');
            }

            $identificacion = 'USR-' . time();
            $contrasennaHash = password_hash($contrasenna, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO usuario 
                    (identificacion, nombre, correoElectronico, contrasenna, estado, telefono, direccion, consecutivoRol)
                 VALUES 
                    (?, ?, ?, ?, 'Activo', ?, '', ?)"
            );

            $stmt->execute([
                $identificacion,
                $nombre,
                $correo,
                $contrasennaHash,
                $telefono,
                $consecutivoRol
            ]);

            $mensaje = 'Usuario creado correctamente.';
        }

        if ($accion === 'editar') {
            $consecutivo = (int)($_POST['consecutivo'] ?? 0);
            $nombre = trim($_POST['nombre'] ?? '');
            $consecutivoRol = (int)($_POST['consecutivoRol'] ?? 0);

            if ($consecutivo <= 0 || $nombre === '' || $consecutivoRol <= 0) {
                throw new Exception('Debe completar nombre y rol.');
            }

            // Solo se edita nombre y rol
            $stmt = $pdo->prepare(
                "UPDATE usuario 
                 SET nombre = ?, consecutivoRol = ?
                 WHERE consecutivo = ?"
            );

            $stmt->execute([$nombre, $consecutivoRol, $consecutivo]);

            $mensaje = 'Usuario actualizado correctamente.';
        }

        if ($accion === 'estado') {
            $consecutivo = (int)($_POST['consecutivo'] ?? 0);
            $estado = $_POST['estado'] ?? '';

            if ($consecutivo <= 0 || !in_array($estado, ['Activo', 'Inactivo'], true)) {
                throw new Exception('Estado no válido.');
            }

            $stmt = $pdo->prepare(
                "UPDATE usuario 
                 SET estado = ?
                 WHERE consecutivo = ?"
            );

            $stmt->execute([$estado, $consecutivo]);

            $mensaje = $estado === 'Activo'
                ? 'Usuario activado correctamente.'
                : 'Usuario desactivado correctamente.';
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Usuario seleccionado para editar
$usuarioEditar = null;

if (isset($_GET['editar'])) {
    $consecutivoEditar = (int)$_GET['editar'];

    $stmt = $pdo->prepare(
        "SELECT consecutivo, nombre, correoElectronico, telefono, estado, consecutivoRol
         FROM usuario
         WHERE consecutivo = ?"
    );

    $stmt->execute([$consecutivoEditar]);
    $usuarioEditar = $stmt->fetch();
}

// Listado de usuarios
$stmtUsuarios = $pdo->query(
    "SELECT 
        u.consecutivo,
        u.nombre,
        u.correoElectronico,
        u.telefono,
        u.estado,
        r.descripcion AS rol
     FROM usuario u
     INNER JOIN rol r ON u.consecutivoRol = r.consecutivo
     ORDER BY u.consecutivo DESC"
);

$usuarios = $stmtUsuarios->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>GameZone | Gestión de usuarios</title>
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
                <a href="admin-productos.php" class="btn btn-outline-primary">Productos</a>
            </div>
        </div>
    </nav>

    <section class="login-section align-items-start">
        <div class="container">

            <div class="login-card mb-4">
                <h1 class="login-card__title">Gestión de usuarios</h1>
                <p class="login-card__subtitle">
                    Crear, editar, activar y desactivar usuarios del sistema.
                </p>
            </div>

            <?php if ($mensaje !== ''): ?>
                <div class="alert alert-success">
                    <?php echo limpiarTexto($mensaje); ?>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?php echo limpiarTexto($error); ?>
                </div>
            <?php endif; ?>

            <div class="row g-4">

                <div class="col-12 col-lg-4">
                    <div class="login-card">

                        <?php if ($usuarioEditar): ?>

                            <h2 class="h5 fw-bold mb-3">Editar usuario</h2>

                            <div class="alert alert-info small">
                                Solo se permite editar nombre y rol.
                            </div>

                            <form method="POST" action="admin-usuarios.php">
                                <input type="hidden" name="accion" value="editar">
                                <input type="hidden" name="consecutivo" value="<?php echo (int)$usuarioEditar['consecutivo']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control"
                                        value="<?php echo limpiarTexto($usuarioEditar['nombre']); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Correo electrónico</label>
                                    <input type="email" class="form-control"
                                        value="<?php echo limpiarTexto($usuarioEditar['correoElectronico']); ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo limpiarTexto($usuarioEditar['telefono']); ?>" disabled>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Rol</label>
                                    <select name="consecutivoRol" class="form-control" required>
                                        <?php foreach ($roles as $rol): ?>
                                            <option value="<?php echo (int)$rol['consecutivo']; ?>"
                                                <?php echo (int)$usuarioEditar['consecutivoRol'] === (int)$rol['consecutivo'] ? 'selected' : ''; ?>>
                                                <?php echo limpiarTexto($rol['descripcion']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-success w-100">
                                    Guardar cambios
                                </button>

                                <a href="admin-usuarios.php" class="btn btn-outline-secondary w-100 mt-2">
                                    Cancelar
                                </a>
                            </form>

                        <?php else: ?>

                            <h2 class="h5 fw-bold mb-3">Crear usuario</h2>

                            <form method="POST" action="admin-usuarios.php">
                                <input type="hidden" name="accion" value="crear">

                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control"
                                        placeholder="Nombre completo" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Correo electrónico</label>
                                    <input type="email" name="correo" class="form-control"
                                        placeholder="usuario@correo.com" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" name="contrasenna" class="form-control"
                                        placeholder="Mínimo 8 caracteres" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" name="telefono" class="form-control"
                                        placeholder="8888-8888" required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Rol</label>
                                    <select name="consecutivoRol" class="form-control" required>
                                        <option value="">Seleccione un rol</option>
                                        <?php foreach ($roles as $rol): ?>
                                            <option value="<?php echo (int)$rol['consecutivo']; ?>">
                                                <?php echo limpiarTexto($rol['descripcion']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-success w-100">
                                    Crear usuario
                                </button>
                            </form>

                        <?php endif; ?>

                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="login-card">
                        <h2 class="h5 fw-bold mb-3">Usuarios registrados</h2>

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
                                    <?php if (count($usuarios) === 0): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                No hay usuarios registrados.
                                            </td>
                                        </tr>
                                    <?php endif; ?>

                                    <?php foreach ($usuarios as $usuario): ?>
                                        <tr>
                                            <td><?php echo limpiarTexto($usuario['nombre']); ?></td>
                                            <td><?php echo limpiarTexto($usuario['correoElectronico']); ?></td>
                                            <td><?php echo limpiarTexto($usuario['telefono']); ?></td>
                                            <td><?php echo limpiarTexto($usuario['rol']); ?></td>

                                            <td>
                                                <?php if ($usuario['estado'] === 'Activo'): ?>
                                                    <span class="badge bg-success">Activo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactivo</span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="text-end">
                                                <a href="admin-usuarios.php?editar=<?php echo (int)$usuario['consecutivo']; ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Editar
                                                </a>

                                                <?php if ($usuario['estado'] === 'Activo'): ?>
                                                    <form method="POST" action="admin-usuarios.php" class="d-inline">
                                                        <input type="hidden" name="accion" value="estado">
                                                        <input type="hidden" name="consecutivo" value="<?php echo (int)$usuario['consecutivo']; ?>">
                                                        <input type="hidden" name="estado" value="Inactivo">

                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            Desactivar
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST" action="admin-usuarios.php" class="d-inline">
                                                        <input type="hidden" name="accion" value="estado">
                                                        <input type="hidden" name="consecutivo" value="<?php echo (int)$usuario['consecutivo']; ?>">
                                                        <input type="hidden" name="estado" value="Activo">

                                                        <button type="submit" class="btn btn-sm btn-outline-success">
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

    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>

</body>

</html>