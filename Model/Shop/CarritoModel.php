
<?php

require_once __DIR__ . '/ProductoModel.php';

// ==========================================
// CONSULTAR CARRITO DEL USUARIO
// ==========================================

function ConsultarCarritoModel($idUsuario)
{
    return ConsultarCursorProductoOracle(
        'BEGIN
            sp_consultar_carrito(
                :id_usuario,
                :resultado
            );
         END;',
        [
            ':id_usuario' => $idUsuario
        ]
    );
}

// ==========================================
// AGREGAR PRODUCTO AL CARRITO
// ==========================================

function AgregarCarritoModel(
    $idUsuario,
    $idProducto,
    $cantidad
)
{
    return EjecutarCambioProductoOracle(
        'BEGIN
            sp_agregar_carrito(
                :id_usuario,
                :id_producto,
                :cantidad
            );
         END;',
        [
            ':id_usuario' => $idUsuario,
            ':id_producto' => $idProducto,
            ':cantidad' => $cantidad
        ]
    );
}

// ==========================================
// ACTUALIZAR CANTIDAD
// ==========================================

function ActualizarCarritoModel(
    $idUsuario,
    $idProducto,
    $cantidad
)
{
    return EjecutarCambioProductoOracle(
        'BEGIN
            sp_actualizar_carrito(
                :id_usuario,
                :id_producto,
                :cantidad
            );
         END;',
        [
            ':id_usuario' => $idUsuario,
            ':id_producto' => $idProducto,
            ':cantidad' => $cantidad
        ]
    );
}

// ==========================================
// ELIMINAR PRODUCTO DEL CARRITO
// ==========================================

function EliminarCarritoModel(
    $idUsuario,
    $idProducto
)
{
    return EjecutarCambioProductoOracle(
        'BEGIN
            sp_eliminar_carrito(
                :id_usuario,
                :id_producto
            );
         END;',
        [
            ':id_usuario' => $idUsuario,
            ':id_producto' => $idProducto
        ]
    );
}

// ==========================================
// VACIAR CARRITO
// ==========================================

function VaciarCarritoModel($idUsuario)
{
    return EjecutarCambioProductoOracle(
        'BEGIN
            sp_vaciar_carrito(:id_usuario);
         END;',
        [
            ':id_usuario' => $idUsuario
        ]
    );
}

// ==========================================
// SINCRONIZAR CARRITO CON LA SESION
// ==========================================

function SincronizarCarritoModel($idUsuario)
{
    $productos = ConsultarCarritoModel($idUsuario);

    $_SESSION['carrito'] = [];

    foreach ($productos as $producto)
    {
        $_SESSION['carrito'][] = [
            'cons_producto' =>
                (int)$producto['cons_producto'],

            'nombre_producto' =>
                $producto['nombre_producto'],

            'precio' =>
                (float)$producto['precio'],

            'imagen' =>
                $producto['imagen'] ?? '',

            'cantidad' =>
                (int)$producto['cantidad'],

            'existencia' =>
                (int)$producto['existencia'],

            'estado' =>
                $producto['estado']
        ];
    }

    return $_SESSION['carrito'];
}
