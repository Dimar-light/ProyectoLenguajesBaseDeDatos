<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Admin/AdminUsuarioModel.php';

    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }

    if (isset($_SESSION['usuario'])) {
        header('Location: /ProyectoLenguajesBaseDeDatos/View/shop/shop.php');
        exit;
    }

    $mensaje = '';
    $tipoMensaje = 'danger';

    if (isset($_POST['btnRegistrarse'])) {
        $nombre    = trim($_POST['nombre'] ?? '');
        $correo    = trim($_POST['correoElectronico'] ?? '');
        $telefono  = trim($_POST['telefono'] ?? '');
        $pass      = $_POST['contrasenna'] ?? '';
        $passConf  = $_POST['confirmarContrasenna'] ?? '';

        if ($nombre === '' || $correo === '' || $telefono === '' || $pass === '') {
            $mensaje = 'Debe completar todos los campos.';
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $mensaje = 'Ingrese un correo electrónico válido.';
        } elseif (strlen($pass) < 8) {
            $mensaje = 'La contraseña debe tener mínimo 8 caracteres.';
        } elseif ($pass !== $passConf) {
            $mensaje = 'Las contraseñas no coinciden.';
        } else {
            $correoExistente = ValidarCorreoUsuarioModel($correo);

            if ($correoExistente) {
                $mensaje = 'Ya existe una cuenta con ese correo electrónico.';
            } else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);

                // Rol 2 = Cliente
                $registrado = RegistrarUsuarioAdminModel($nombre, $correo, $hash, $telefono, 2);

                if ($registrado) {
                    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php?registered=1&email=' . urlencode($correo));
                    exit;
                }

                $mensaje = 'No se pudo completar el registro. Intente de nuevo.';
            }
        }
    }
?>