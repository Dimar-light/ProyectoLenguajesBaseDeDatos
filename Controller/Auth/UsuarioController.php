<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Auth/UsuarioModel.php';

$usuarioController = new UsuarioController();

if (isset($_GET['op'])) {
    if ($_GET['op'] == 'login') {
        $usuarioController->login();
    } elseif ($_GET['op'] == 'logout') {
        $usuarioController->logout();
    }
}

class UsuarioController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new UsuarioModel();
    }

    public function login()
    {
        $correo = $_POST['txtCorreo'];
        $contrasenna = $_POST['txtContrasenna'];

        $usuario = $this->modelo->validarLogin($correo, $contrasenna);

        if ($usuario != null) {
            $_SESSION['id_usuario'] = $usuario['consecutivo'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['id_rol'] = $usuario['consecutivoRol'];

            header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/index.php");
            exit();
        } else {
            $_SESSION['error_login'] = "Correo electrónico o contraseña incorrectos.";
            header("Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php");
            exit();
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/index.php");
        exit();
    }
}