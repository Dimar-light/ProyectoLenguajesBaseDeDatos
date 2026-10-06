<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shop/InventarioModel.php';
 
    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }

    if (!isset($_SESSION['usuario']['consecutivoRol']) || $_SESSION['usuario']['consecutivoRol'] != 1) 
    {
        header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/index.php");
        exit();
    }
 
    if(isset($_POST["btnRegistrarMovimiento"]))
    {
        $consProducto    = (int)($_POST["cons_producto"] ?? 0);
        $tipoMovimiento  = $_POST["tipo_movimiento"] ?? "";
        $cantidad        = (int)($_POST["cantidad"] ?? 0);
        $observaciones   = trim($_POST["observaciones"] ?? "");
 
        if(
            $consProducto <= 0 ||
            $tipoMovimiento == "" ||
            $cantidad <= 0 ||
            $observaciones == ""
        )
        {
            $_SESSION["error_inventario"] = "Debe completar todos los campos correctamente.";
        }
        else if($tipoMovimiento != "entrada" && $tipoMovimiento != "salida")
        {
            $_SESSION["error_inventario"] = "Tipo de movimiento no válido.";
        }
        else
        {
            if($tipoMovimiento == "salida")
            {
                $stockActual = ObtenerExistenciaProductoModel($consProducto);
 
                if($cantidad > $stockActual)
                {
                    $_SESSION["error_inventario"] = "No hay stock suficiente. Existencia actual: " . $stockActual;
                    header("Location: /ProyectoLenguajesBaseDeDatos/View/admin/inventario.php");
                    exit();
                }
            }
 
            $resultado = RegistrarMovimientoInventarioModel(
                $consProducto,
                $cantidad,
                $tipoMovimiento,
                $observaciones
            );
 
            if($resultado)
            {
                $_SESSION["msg_inventario"] = "El movimiento se registró correctamente.";
            }
            else
            {
                $_SESSION["error_inventario"] = "No se pudo registrar el movimiento. Intente de nuevo.";
            }
        }

        header("Location: /ProyectoLenguajesBaseDeDatos/View/admin/inventario.php");
        exit();
    }
 
    $productos = ObtenerTodosLosProductosModel();
    $productosCriticos = ObtenerProductosStockCriticoModel();
?>