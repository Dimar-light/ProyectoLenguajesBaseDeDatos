<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shop/InventarioModel.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: /ProyectoLenguajesBaseDeDatos/View/auth/login.php");
    exit();
}


if (isset($_POST['btnAgregarCarrito']))
{
    $consProducto    = (int)($_POST['cons_producto'] ?? 0);
    $cantidad        = (int)($_POST['cantidad'] ?? 1);
    $nombreProducto  = trim($_POST['nombre_producto'] ?? '');
    $precio          = (float)($_POST['precio'] ?? 0);
    $imagen          = trim($_POST['imagen'] ?? '');

    if ($consProducto <= 0 || $cantidad <= 0) {
        header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/shop-single.php?id=$consProducto&error=1");
        exit();
    }

    $stockActual = ObtenerExistenciaProductoModel($consProducto);

    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    // Si ya existe en el carrito, sumar cantidad
    $yaExiste = false;
    foreach ($_SESSION['carrito'] as &$item) {
        if ((int)$item['cons_producto'] === $consProducto) {
            $nuevaCantidad = $item['cantidad'] + $cantidad;
            if ($nuevaCantidad > $stockActual) {
                $nuevaCantidad = $stockActual;
            }
            $item['cantidad'] = $nuevaCantidad;
            $yaExiste = true;
            break;
        }
    }
    unset($item);

    // Si no existe, agregar nuevo item
    if (!$yaExiste) {
        $cantidadFinal = min($cantidad, $stockActual);
        $_SESSION['carrito'][] = [
            'cons_producto'   => $consProducto,
            'nombre_producto' => $nombreProducto,
            'precio'          => $precio,
            'imagen'          => $imagen,
            'cantidad'        => $cantidadFinal,
        ];
    }

    header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/carrito.php");
    exit();
}


if (isset($_POST['btnActualizarCantidad']))
{
    $consProducto = (int)($_POST['cons_producto'] ?? 0);
    $cantidad     = (int)($_POST['cantidad'] ?? 1);

    if ($consProducto > 0 && $cantidad > 0 && isset($_SESSION['carrito'])) {
        $stockActual = ObtenerExistenciaProductoModel($consProducto);

        foreach ($_SESSION['carrito'] as &$item) {
            if ((int)$item['cons_producto'] === $consProducto) {
                $item['cantidad'] = min($cantidad, $stockActual);
                break;
            }
        }
        unset($item);
    }

    header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/carrito.php");
    exit();
}


if (isset($_POST['btnEliminarProducto']))
{
    $consProducto = (int)($_POST['cons_producto'] ?? 0);

    if ($consProducto > 0 && isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = array_values(
            array_filter(
                $_SESSION['carrito'],
                fn($item) => (int)$item['cons_producto'] !== $consProducto
            )
        );
    }

    header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/carrito.php");
    exit();
}


if (isset($_POST['btnVaciarCarrito']))
{
    unset($_SESSION['carrito']);
    header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/carrito.php");
    exit();
}

// Si llega sin ningún botón válido
header("Location: /ProyectoLenguajesBaseDeDatos/View/shop/shop.php");
exit();