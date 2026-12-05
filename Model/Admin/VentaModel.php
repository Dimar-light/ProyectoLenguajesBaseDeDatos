
<?php

require_once __DIR__ . '/../Shared/Database.php';

// ==========================================
// CONSULTAR CLIENTES CON VENTAS
// ==========================================

function ConsultarClientesConVentasModel()
{
    return ConsultarCursorVentaOracle(
        'BEGIN
            sp_consultar_clientes_ventas(
                :resultado
            );
         END;'
    );
}

// ==========================================
// CONSULTAR PRODUCTOS VENDIDOS
// ==========================================

function ConsultarProductosVendidosModel()
{
    return ConsultarCursorVentaOracle(
        'BEGIN
            sp_consultar_productos_vendidos(
                :resultado
            );
         END;'
    );
}

// ==========================================
// CONSULTAR VENTAS DETALLADAS
// ==========================================

function ConsultarVentasDetalladasModel(
    $fechaInicio,
    $fechaFin,
    $consecutivoCliente,
    $consProducto
)
{
    $fechaInicio = trim($fechaInicio);
    $fechaFin = trim($fechaFin);

    $sql = "BEGIN
                sp_consultar_ventas_detalladas(
                    TO_DATE(:fecha_inicio, 'YYYY-MM-DD'),
                    TO_DATE(:fecha_fin, 'YYYY-MM-DD'),
                    :id_usuario,
                    :id_producto,
                    :resultado
                );
            END;";

    return ConsultarCursorVentaOracle(
        $sql,
        [
            ':fecha_inicio' => $fechaInicio,
            ':fecha_fin' => $fechaFin,
            ':id_usuario' => (int)$consecutivoCliente,
            ':id_producto' => (int)$consProducto
        ]
    );
}

// ==========================================
// FUNCION AUXILIAR PARA CURSORES ORACLE
// ==========================================

function ConsultarCursorVentaOracle(
    $sql,
    $parametros = []
)
{
    $conn = null;
    $stmt = null;
    $cursor = null;

    try
    {
        $conn = Database::getConnection();

        $stmt = oci_parse($conn, $sql);

        VerificarResultadoVentaOracle(
            $stmt,
            $conn
        );

        foreach(array_keys($parametros) as $clave)
        {
            $tipo = is_int($parametros[$clave])
                ? SQLT_INT
                : SQLT_CHR;

            VerificarResultadoVentaOracle(
                oci_bind_by_name(
                    $stmt,
                    $clave,
                    $parametros[$clave],
                    -1,
                    $tipo
                ),
                $stmt
            );
        }

        $cursor = oci_new_cursor($conn);

        VerificarResultadoVentaOracle(
            $cursor,
            $conn
        );

        VerificarResultadoVentaOracle(
            oci_bind_by_name(
                $stmt,
                ':resultado',
                $cursor,
                -1,
                OCI_B_CURSOR
            ),
            $stmt
        );

        VerificarResultadoVentaOracle(
            oci_execute(
                $stmt,
                OCI_NO_AUTO_COMMIT
            ),
            $stmt
        );

        VerificarResultadoVentaOracle(
            oci_execute(
                $cursor,
                OCI_NO_AUTO_COMMIT
            ),
            $cursor
        );

        $datos = [];

        while(
            ($fila = oci_fetch_assoc($cursor))
            !== false
        )
        {
            $datos[] = $fila;
        }

        return $datos;
    }
    catch(Throwable $e)
    {
        error_log(
            'ConsultarCursorVentaOracle: ' .
            $e->getMessage()
        );

        throw new RuntimeException(
            'No se pudo consultar el historial de ventas.',
            0,
            $e
        );
    }
    finally
    {
        if($cursor)
        {
            oci_free_statement($cursor);
        }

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
// VERIFICAR RESULTADOS DE OCI8
// ==========================================

function VerificarResultadoVentaOracle(
    $resultado,
    $recurso
)
{
    if($resultado === false)
    {
        $error = oci_error($recurso);

        throw new RuntimeException(
            $error['message']
                ?? 'Error desconocido de Oracle.'
        );
    }

    return $resultado;
}
