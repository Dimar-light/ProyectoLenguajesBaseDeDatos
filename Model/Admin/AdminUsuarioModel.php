<?php

require_once __DIR__ . '/../Shared/UtilitarioModel.php';
require_once __DIR__ . '/../Shared/Database.php';


// CONSULTAR ROLES

function ConsultarRolesModel()
{
    return ConsultarCursorUsuarioOracle(
        "BEGIN sp_consultar_roles(:resultado); END;"
    );
}


// VALIDAR CORREO ELECTRONICO

function ValidarCorreoUsuarioModel($correoElectronico)
{
    $conn = null;
    $stmt = null;

    try
    {
        $conn = Database::getConnection();

        $sql = "BEGIN
                    sp_validar_correo(:correo, :total);
                END;";

        $stmt = oci_parse($conn, $sql);

        $total = 0;

        oci_bind_by_name($stmt, ':correo', $correoElectronico);
        oci_bind_by_name($stmt, ':total', $total, -1, SQLT_INT);

        if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT))
        {
            $error = oci_error($stmt);
            throw new RuntimeException($error['message']);
        }

        return $total > 0;
    }
    catch (Throwable $e)
    {
        error_log('ValidarCorreoUsuarioModel: ' . $e->getMessage());

        return true;
    }
    finally
    {
        if ($stmt)
        {
            oci_free_statement($stmt);
        }

        if ($conn)
        {
            oci_close($conn);
        }
    }
}


// REGISTRAR USUARIO

function RegistrarUsuarioAdminModel(
    $nombre,
    $correoElectronico,
    $contrasenna,
    $telefono,
    $consecutivoRol
)
{
    $sql = "BEGIN
                sp_registrar_usuario(
                    :nombre,
                    :correo,
                    :contrasena,
                    :telefono,
                    :rol
                );
            END;";

    return EjecutarCambioUsuarioOracle($sql, [
        ':nombre' => $nombre,
        ':correo' => $correoElectronico,
        ':contrasena' => $contrasenna,
        ':telefono' => $telefono,
        ':rol' => (int)$consecutivoRol
    ]);
}


// CONSULTAR TODOS LOS USUARIOS

function ConsultarUsuariosModel()
{
    return ConsultarCursorUsuarioOracle(
        "BEGIN sp_consultar_usuarios(:resultado); END;"
    );
}


// CONSULTAR UN USUARIO ESPECIFICO

function ConsultarUsuarioModel($consecutivo)
{
    $sql = "BEGIN
                sp_consultar_usuario(:id, :resultado);
            END;";

    $datos = ConsultarCursorUsuarioOracle($sql, [
        ':id' => (int)$consecutivo
    ]);

    return $datos[0] ?? null;
}


// ACTUALIZAR USUARIO

function ActualizarUsuarioModel(
    $consecutivo,
    $nombre,
    $consecutivoRol
)
{
    $sql = "BEGIN
                sp_actualizar_usuario(
                    :id,
                    :nombre,
                    :rol
                );
            END;";

    return EjecutarCambioUsuarioOracle($sql, [
        ':id' => (int)$consecutivo,
        ':nombre' => $nombre,
        ':rol' => (int)$consecutivoRol
    ]);
}


// CAMBIAR ESTADO DEL USUARIO

function CambiarEstadoUsuarioModel($consecutivo, $estado)
{
    $sql = "BEGIN
                sp_cambiar_estado_usuario(
                    :id,
                    :estado
                );
            END;";

    return EjecutarCambioUsuarioOracle($sql, [
        ':id' => (int)$consecutivo,
        ':estado' => $estado
    ]);
}


// FUNCION AUXILIAR PARA CONSULTAS CON CURSOR

function ConsultarCursorUsuarioOracle($sql, $parametros = [])
{
    $conn = null;
    $stmt = null;
    $cursor = null;

    try
    {
        $conn = Database::getConnection();

        $stmt = oci_parse($conn, $sql);
        $cursor = oci_new_cursor($conn);

        if (!$stmt || !$cursor)
        {
            throw new RuntimeException(
                'No se pudo preparar la consulta.'
            );
        }

        foreach (array_keys($parametros) as $clave)
        {
            $tipo = is_int($parametros[$clave])
                ? SQLT_INT
                : SQLT_CHR;

            oci_bind_by_name(
                $stmt,
                $clave,
                $parametros[$clave],
                -1,
                $tipo
            );
        }

        oci_bind_by_name(
            $stmt,
            ':resultado',
            $cursor,
            -1,
            OCI_B_CURSOR
        );

        if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT))
        {
            $error = oci_error($stmt);
            throw new RuntimeException($error['message']);
        }

        if (!oci_execute($cursor, OCI_NO_AUTO_COMMIT))
        {
            $error = oci_error($cursor);
            throw new RuntimeException($error['message']);
        }

        $datos = [];

        while ($fila = oci_fetch_assoc($cursor))
        {
            $datos[] = $fila;
        }

        return $datos;
    }
    catch (Throwable $e)
    {
        error_log(
            'ConsultarCursorUsuarioOracle: ' .
            $e->getMessage()
        );

        return [];
    }
    finally
    {
        if ($cursor)
        {
            oci_free_statement($cursor);
        }

        if ($stmt)
        {
            oci_free_statement($stmt);
        }

        if ($conn)
        {
            oci_close($conn);
        }
    }
}


// FUNCION AUXILIAR PARA INSERT Y UPDATE

function EjecutarCambioUsuarioOracle($sql, $parametros)
{
    $conn = null;
    $stmt = null;

    try
    {
        $conn = Database::getConnection();

        $stmt = oci_parse($conn, $sql);

        if (!$stmt)
        {
            throw new RuntimeException(
                'No se pudo preparar la operacion.'
            );
        }

        foreach (array_keys($parametros) as $clave)
        {
            $tipo = is_int($parametros[$clave])
                ? SQLT_INT
                : SQLT_CHR;

            oci_bind_by_name(
                $stmt,
                $clave,
                $parametros[$clave],
                -1,
                $tipo
            );
        }

        if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT))
        {
            $error = oci_error($stmt);
            throw new RuntimeException($error['message']);
        }

        if (!oci_commit($conn))
        {
            $error = oci_error($conn);
            throw new RuntimeException($error['message']);
        }

        return true;
    }
    catch (Throwable $e)
    {
        if ($conn)
        {
            oci_rollback($conn);
        }

        error_log(
            'EjecutarCambioUsuarioOracle: ' .
            $e->getMessage()
        );

        return false;
    }
    finally
    {
        if ($stmt)
        {
            oci_free_statement($stmt);
        }

        if ($conn)
        {
            oci_close($conn);
        }
    }
}