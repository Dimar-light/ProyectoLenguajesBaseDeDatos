<?php

require_once __DIR__ . '/../../Model/Shared/Session.php';
require_once __DIR__ . '/../../Model/Shared/Csrf.php';

IniciarSesionSegura();

require_once __DIR__ . '/../../Model/Admin/AdminUsuarioModel.php';

// ==========================================
// VALIDAR PERMISOS DE ADMINISTRADOR
// ==========================================

if (
    !isset($_SESSION['usuario']) ||
    (int) ($_SESSION['usuario']['consecutivoRol'] ?? 0) !== 1
) {
    http_response_code(403);
    exit('Acceso no autorizado.');
}

// ==========================================
// VALIDAR TOKEN CSRF
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ValidarTokenCSRF();
}

$usuarioEditar = null;
if (isset($_POST["btnRegistrarUsuario"])) {
    $nombre = trim($_POST["nombre"]);
    $correoElectronico = trim($_POST["correoElectronico"]);
    $contrasenna = $_POST["contrasenna"];
    $telefono = trim($_POST["telefono"]);
    $consecutivoRol = $_POST["consecutivoRol"];

    if (
        $nombre == "" ||
        $correoElectronico == "" ||
        $contrasenna == "" ||
        $telefono == "" ||
        $consecutivoRol == ""
    ) {
        $_POST["Mensaje"] = "Debe completar todos los campos.";
        $_POST["TipoMensaje"] = "danger";
    } else if (!filter_var($correoElectronico, FILTER_VALIDATE_EMAIL)) {
        $_POST["Mensaje"] = "Debe ingresar un correo electrónico válido.";
        $_POST["TipoMensaje"] = "danger";
    } else if (strlen($contrasenna) < 8) {
        $_POST["Mensaje"] = "La contraseña debe tener mínimo 8 caracteres.";
        $_POST["TipoMensaje"] = "danger";
    } else {
        $datos = ValidarCorreoUsuarioModel($correoElectronico);

        if ($datos) {
            $_POST["Mensaje"] = "El correo electrónico ya existe en el sistema.";
            $_POST["TipoMensaje"] = "danger";
        } else {
            $contrasenna = password_hash($contrasenna, PASSWORD_DEFAULT);

            $datos = RegistrarUsuarioAdminModel(
                $nombre,
                $correoElectronico,
                $contrasenna,
                $telefono,
                $consecutivoRol
            );

            if ($datos) {
                header("Location: admin-usuarios.php");
                exit();
            }

            $_POST["Mensaje"] = "No se ha podido registrar el usuario correctamente.";
            $_POST["TipoMensaje"] = "danger";
        }
    }
}

if (isset($_POST["btnEditarUsuario"])) {
    $consecutivo = $_POST["consecutivo"];

    $usuarioEditar = ConsultarUsuarioModel($consecutivo);
}

if (isset($_POST["btnActualizarUsuario"])) {
    $consecutivo = $_POST["consecutivo"];
    $nombre = trim($_POST["nombre"]);
    $consecutivoRol = $_POST["consecutivoRol"];

    if (
        (int) $consecutivo ===
        (int) $_SESSION['usuario']['consecutivo']
        && (int) $consecutivoRol !== 1
    ) {
        $_POST["Mensaje"] =
            "No puede cambiar su propio rol de administrador.";

        $_POST["TipoMensaje"] = "danger";

        $usuarioEditar = ConsultarUsuarioModel($consecutivo);
    } else if ($nombre == "" || $consecutivoRol == "") {
        $_POST["Mensaje"] = "Debe completar el nombre y el rol.";
        $_POST["TipoMensaje"] = "danger";

        $usuarioEditar = ConsultarUsuarioModel($consecutivo);
    } else {
        $datos = ActualizarUsuarioModel(
            $consecutivo,
            $nombre,
            $consecutivoRol
        );

        if ($datos) {
            header("Location: admin-usuarios.php");
            exit();
        }

        $_POST["Mensaje"] = "No se ha podido actualizar el usuario correctamente.";
        $_POST["TipoMensaje"] = "danger";

        $usuarioEditar = ConsultarUsuarioModel($consecutivo);
    }
}

if (isset($_POST["btnCambiarEstadoUsuario"])) {
    $consecutivo = (int) $_POST["consecutivo"];
    $estado = $_POST["estado"];

    $usuarioActual = (int) $_SESSION['usuario']['consecutivo'];

    if ($consecutivo === $usuarioActual && $estado === "Inactivo") {
        $_POST["Mensaje"] =
            "No puede desactivar su propia cuenta.";

        $_POST["TipoMensaje"] = "danger";
    } else {
        if ($estado == "Activo" || $estado == "Inactivo") {
            $datos = CambiarEstadoUsuarioModel(
                $consecutivo,
                $estado
            );

            if ($datos) {
                header("Location: admin-usuarios.php");
                exit();
            }
        }

        $_POST["Mensaje"] =
            "No se ha podido cambiar el estado del usuario.";

        $_POST["TipoMensaje"] = "danger";
    }
}

$roles = ConsultarRolesModel();
$usuarios = ConsultarUsuariosModel();
?>