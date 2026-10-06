<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Admin/AdminUsuarioModel.php';

    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }

    $usuarioEditar = null;

    if(isset($_POST["btnRegistrarUsuario"]))
    {
        $nombre = trim($_POST["nombre"]);
        $correoElectronico = trim($_POST["correoElectronico"]);
        $contrasenna = $_POST["contrasenna"];
        $telefono = trim($_POST["telefono"]);
        $consecutivoRol = $_POST["consecutivoRol"];

        if(
            $nombre == "" ||
            $correoElectronico == "" ||
            $contrasenna == "" ||
            $telefono == "" ||
            $consecutivoRol == ""
        )
        {
            $_POST["Mensaje"] = "Debe completar todos los campos.";
            $_POST["TipoMensaje"] = "danger";
        }
        else if(!filter_var($correoElectronico, FILTER_VALIDATE_EMAIL))
        {
            $_POST["Mensaje"] = "Debe ingresar un correo electrónico válido.";
            $_POST["TipoMensaje"] = "danger";
        }
        else if(strlen($contrasenna) < 8)
        {
            $_POST["Mensaje"] = "La contraseña debe tener mínimo 8 caracteres.";
            $_POST["TipoMensaje"] = "danger";
        }
        else
        {
            $datos = ValidarCorreoUsuarioModel($correoElectronico);

            if($datos)
            {
                $_POST["Mensaje"] = "El correo electrónico ya existe en el sistema.";
                $_POST["TipoMensaje"] = "danger";
            }
            else
            {
                $contrasenna = password_hash($contrasenna, PASSWORD_DEFAULT);

                $datos = RegistrarUsuarioAdminModel(
                    $nombre,
                    $correoElectronico,
                    $contrasenna,
                    $telefono,
                    $consecutivoRol
                );

                if($datos)
                {
                    header("Location: admin-usuarios.php");
                    exit();
                }

                $_POST["Mensaje"] = "No se ha podido registrar el usuario correctamente.";
                $_POST["TipoMensaje"] = "danger";
            }
        }
    }

    if(isset($_POST["btnEditarUsuario"]))
    {
        $consecutivo = $_POST["consecutivo"];

        $usuarioEditar = ConsultarUsuarioModel($consecutivo);
    }

    if(isset($_POST["btnActualizarUsuario"]))
    {
        $consecutivo = $_POST["consecutivo"];
        $nombre = trim($_POST["nombre"]);
        $consecutivoRol = $_POST["consecutivoRol"];

        if($nombre == "" || $consecutivoRol == "")
        {
            $_POST["Mensaje"] = "Debe completar el nombre y el rol.";
            $_POST["TipoMensaje"] = "danger";

            $usuarioEditar = ConsultarUsuarioModel($consecutivo);
        }
        else
        {
            $datos = ActualizarUsuarioModel(
                $consecutivo,
                $nombre,
                $consecutivoRol
            );

            if($datos)
            {
                header("Location: admin-usuarios.php");
                exit();
            }

            $_POST["Mensaje"] = "No se ha podido actualizar el usuario correctamente.";
            $_POST["TipoMensaje"] = "danger";

            $usuarioEditar = ConsultarUsuarioModel($consecutivo);
        }
    }

    if(isset($_POST["btnCambiarEstadoUsuario"]))
    {
        $consecutivo = $_POST["consecutivo"];
        $estado = $_POST["estado"];

        if($estado == "Activo" || $estado == "Inactivo")
        {
            $datos = CambiarEstadoUsuarioModel(
                $consecutivo,
                $estado
            );

            if($datos)
            {
                header("Location: admin-usuarios.php");
                exit();
            }
        }

        $_POST["Mensaje"] = "No se ha podido cambiar el estado del usuario.";
        $_POST["TipoMensaje"] = "danger";
    }

    $roles = ConsultarRolesModel();
    $usuarios = ConsultarUsuariosModel();
?>