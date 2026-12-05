
<?php

require_once __DIR__ . '/../Shared/UtilitarioModel.php';
require_once __DIR__ . '/../Shared/Database.php';
require_once __DIR__ . '/ProductoModel.php';

// ==========================================
// CONSULTAR TODOS LOS PRODUCTOS
// ==========================================

function ObtenerTodosLosProductosModel()
{
    return ConsultarProductosModel();
}

// ==========================================
// CONSULTAR PRODUCTOS CON STOCK CRITICO
// ==========================================

function ObtenerProductosStockCriticoModel()
{
    return ConsultarCursorProductoOracle(
        'BEGIN
            sp_consultar_stock_critico(:resultado);
         END;'
    );
}

// ==========================================
// CONSULTAR EXISTENCIA DE UN PRODUCTO
// ==========================================

function ObtenerExistenciaProductoModel($consProducto)
{
    $conn = null;
    $stmt = null;

    try
    {
        $conn = Database::getConnection();

        $sql = 'BEGIN
                    sp_obtener_existencia(
                        :id_producto,
                        :existencia
                    );
                END;';

        $stmt = oci_parse($conn, $sql);

        VerificarResultadoProductoOracle(
            $stmt,
            $conn
        );

        $stock = 0;

        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':id_producto',
                $consProducto,
                -1,
                SQLT_INT
            ),
            $stmt
        );

        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':existencia',
                $stock,
                -1,
                SQLT_INT
            ),
            $stmt
        );

        VerificarResultadoProductoOracle(
            oci_execute(
                $stmt,
                OCI_NO_AUTO_COMMIT
            ),
            $stmt
        );

        return (int)$stock;
    }
    catch(Throwable $e)
    {
        error_log(
            'ObtenerExistenciaProductoModel: ' .
            $e->getMessage()
        );

        return 0;
    }
    finally
    {
        if($stmt)
        {
            oci_free_statement($stmt);
        }

        if($conn)
        {
            oci_close($conn);
        }
    }
}

// ==========================================
// REGISTRAR MOVIMIENTOS DE INVENTARIO
// ==========================================

function RegistrarMovimientoInventarioModel(
    $consProducto,
    $cantidad,
    $tipoMovimiento,
    $observaciones
)
{
    $idUsuario = (int)(
        $_SESSION['usuario']['consecutivo'] ?? 0
    );

    $rolUsuario = (int)(
        $_SESSION['usuario']['consecutivoRol'] ?? 0
    );

    if($idUsuario <= 0 || $rolUsuario !== 1)
    {
        return false;
    }

    $sql = 'BEGIN
                sp_registrar_movimiento(
                    :id_producto,
                    :id_usuario,
                    :cantidad,
                    :tipo_movimiento,
                    :observaciones
                );
            END;';

    return EjecutarCambioProductoOracle(
        $sql,
        [
            ':id_producto' => $consProducto,
            ':id_usuario' => $idUsuario,
            ':cantidad' => $cantidad,
            ':tipo_movimiento' => $tipoMovimiento,
            ':observaciones' => $observaciones
        ]
    );
}

// ==========================================
// CONSULTAR HISTORIAL DE MOVIMIENTOS
// ==========================================

function ConsultarMovimientosInventarioModel()
{
    return ConsultarCursorProductoOracle(
        'BEGIN
            sp_consultar_movimientos(:resultado);
         END;'
    );
}

// ==========================================
// PROCESAR COMPRA COMPLETA EN ORACLE
// ==========================================

function ProcesarCompraCompletaModel(
    $consecutivoUsuario
)
{
    $conn = null;
    $stmt = null;

    try
    {
        $consecutivoUsuario =
            (int)$consecutivoUsuario;

        if($consecutivoUsuario <= 0)
        {
            return [
                'exito' => false,
                'codigo' => -4,
                'mensaje' => 'Usuario no autorizado.'
            ];
        }

        $conn = Database::getConnection();

        $sql = 'BEGIN
                    sp_procesar_compra(
                        :id_usuario,
                        :mensaje,
                        :codigo
                    );
                END;';

        $stmt = oci_parse($conn, $sql);

        VerificarResultadoProductoOracle(
            $stmt,
            $conn
        );

        $mensaje = '';
        $codigo = 0;

        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':id_usuario',
                $consecutivoUsuario,
                -1,
                SQLT_INT
            ),
            $stmt
        );

        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':mensaje',
                $mensaje,
                4000,
                SQLT_CHR
            ),
            $stmt
        );

        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':codigo',
                $codigo,
                -1,
                SQLT_INT
            ),
            $stmt
        );

        // Ejecutar sin confirmar automaticamente

        VerificarResultadoProductoOracle(
            oci_execute(
                $stmt,
                OCI_NO_AUTO_COMMIT
            ),
            $stmt
        );

        $codigo = (int)$codigo;

        // ======================================
        // VALIDAR RESULTADO DEL PROCEDIMIENTO
        // ======================================

        if($codigo !== 1)
        {
            oci_rollback($conn);

            $mensajes = [
                -1 => 'El carrito está vacío.',
                -2 => 'No hay existencias suficientes.',
                -3 => 'Existe un producto inactivo.',
                -4 => 'Usuario no autorizado o inactivo.',
                -5 => 'Cantidad de producto no válida.'
            ];

            if(!isset($mensajes[$codigo]))
            {
                error_log(
                    'SP_PROCESAR_COMPRA: ' .
                    $mensaje
                );
            }

            return [
                'exito' => false,
                'codigo' => $codigo,
                'mensaje' => $mensajes[$codigo]
                    ?? 'No se pudo procesar la compra.'
            ];
        }

        // ======================================
        // OBTENER IDENTIFICADOR DE LA VENTA
        // ======================================

        $consVenta = 0;

        if(preg_match(
            '/ID Venta:\s*(\d+)/i',
            $mensaje,
            $coincidencias
        ))
        {
            $consVenta = (int)$coincidencias[1];
        }

        if($consVenta <= 0)
        {
            throw new RuntimeException(
                'No se pudo identificar la venta.'
            );
        }

        // ======================================
        // CONFIRMAR TRANSACCION
        // ======================================

        VerificarResultadoProductoOracle(
            oci_commit($conn),
            $conn
        );

        return [
            'exito' => true,
            'codigo' => 1,
            'cons_venta' => $consVenta,
            'mensaje' => 'Compra realizada correctamente.'
        ];
    }
    catch(Throwable $e)
    {
        if($conn)
        {
            oci_rollback($conn);
        }

        error_log(
            'ProcesarCompraCompletaModel: ' .
            $e->getMessage()
        );

        return [
            'exito' => false,
            'codigo' => 0,
            'mensaje' => 'Ocurrió un error al procesar la compra.'
        ];
    }
    finally
    {
        if($stmt)
        {
            oci_free_statement($stmt);
        }

        if($conn)
        {
            oci_close($conn);
        }
    }
}
