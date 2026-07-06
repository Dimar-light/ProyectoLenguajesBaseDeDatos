<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../Model/InventarioModel.php';

$inventarioController = new InventarioController();

if (isset($_GET['op'])) {
    if ($_GET['op'] == 'registrarMovimiento') {
        $inventarioController->registrarMovimiento();
    }
}

class InventarioController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new InventarioModel();
    }

    public function registrarMovimiento()
    {
        if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 1) {
            header("Location: ../View/index.php");
            exit();
        }

        $cons_producto = intval($_POST['cons_producto']);
        $tipo_movimiento = $_POST['tipo_movimiento'];
        $cantidad = intval($_POST['cantidad']);
        $observaciones = $_POST['observaciones'];

        $exito = $this->modelo->registrarMovimientoInventario($cons_producto, $cantidad, $tipo_movimiento, $observaciones);

        if ($exito) {
            $_SESSION['msg_inventario'] = "El movimiento se procesó e impactó el almacén con éxito.";
        } else {
            $_SESSION['error_inventario'] = "No se pudo registrar el movimiento. Verifique los parámetros o el log de errores.";
        }

        header("Location: ../View/inventario.php");
        exit();
    }
}