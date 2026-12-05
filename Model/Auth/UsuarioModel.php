<?php

require_once __DIR__ . '/../Shared/Database.php';

class UsuarioModel
{
    public function validarSesionUsuario(int $idUsuario): ?array
    {
        $conn = null;
        $stmt = null;
        $cursor = null;

        try {
            $conn = Database::getConnection();

            $sql = "BEGIN
                    sp_validar_sesion_usuario(
                        :id_usuario,
                        :resultado
                    );
                END;";

            $stmt = oci_parse($conn, $sql);
            $cursor = oci_new_cursor($conn);

            if (!$stmt || !$cursor) {
                throw new RuntimeException(
                    'No fue posible preparar la validacion.'
                );
            }

            oci_bind_by_name(
                $stmt,
                ':id_usuario',
                $idUsuario,
                -1,
                SQLT_INT
            );

            oci_bind_by_name(
                $stmt,
                ':resultado',
                $cursor,
                -1,
                OCI_B_CURSOR
            );

            if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {
                $error = oci_error($stmt);
                throw new RuntimeException($error['message']);
            }

            if (!oci_execute($cursor, OCI_NO_AUTO_COMMIT)) {
                $error = oci_error($cursor);
                throw new RuntimeException($error['message']);
            }

            $usuario = oci_fetch_assoc($cursor);

            return $usuario ?: null;

        } catch (Throwable $e) {

            error_log(
                'validarSesionUsuario: ' .
                $e->getMessage()
            );

            throw $e;

        } finally {

            if ($cursor) {
                oci_free_statement($cursor);
            }

            if ($stmt) {
                oci_free_statement($stmt);
            }

            if ($conn) {
                oci_close($conn);
            }
        }
    }


    public function buscarPorCorreo(string $correo): ?array
    {
        $connection = null;
        $statement = null;
        $cursor = null;

        try {

            $connection = Database::getConnection();

            $cursor = oci_new_cursor($connection);

            $sql = "BEGIN
                    sp_buscar_usuario_correo(
                        :correo,
                        :resultado
                    );
                END;";

            $statement = oci_parse($connection, $sql);

            if (!$statement || !$cursor) {
                throw new RuntimeException(
                    'No fue posible preparar la consulta.'
                );
            }

            oci_bind_by_name(
                $statement,
                ':correo',
                $correo
            );

            oci_bind_by_name(
                $statement,
                ':resultado',
                $cursor,
                -1,
                OCI_B_CURSOR
            );

            if (!oci_execute($statement, OCI_NO_AUTO_COMMIT)) {
                $error = oci_error($statement);
                throw new RuntimeException($error['message']);
            }

            if (!oci_execute($cursor, OCI_NO_AUTO_COMMIT)) {
                $error = oci_error($cursor);
                throw new RuntimeException($error['message']);
            }

            $usuario = oci_fetch_assoc($cursor);

            return $usuario ?: null;

        } catch (Throwable $exception) {

            error_log(
                'Error en buscarPorCorreo: ' .
                $exception->getMessage()
            );

            return null;

        } finally {

            if ($cursor) {
                oci_free_statement($cursor);
            }

            if ($statement) {
                oci_free_statement($statement);
            }

            if ($connection) {
                oci_close($connection);
            }
        }
    }

    public function buscarParaRecuperacion(string $correo): ?array
    {
        $conn = null;
        $stmt = null;
        $cursor = null;

        try {
            $conn = Database::getConnection();

            $sql = "BEGIN
                    sp_buscar_usuario_recuperacion(
                        :correo,
                        :resultado
                    );
                END;";

            $stmt = oci_parse($conn, $sql);
            $cursor = oci_new_cursor($conn);

            if (!$stmt || !$cursor) {
                throw new RuntimeException(
                    'No se pudo preparar la consulta.'
                );
            }

            oci_bind_by_name($stmt, ':correo', $correo);

            oci_bind_by_name(
                $stmt,
                ':resultado',
                $cursor,
                -1,
                OCI_B_CURSOR
            );

            if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {
                $error = oci_error($stmt);
                throw new RuntimeException($error['message']);
            }

            if (!oci_execute($cursor, OCI_NO_AUTO_COMMIT)) {
                $error = oci_error($cursor);
                throw new RuntimeException($error['message']);
            }

            $usuario = oci_fetch_assoc($cursor);

            return $usuario ?: null;
        } catch (Throwable $e) {
            error_log(
                'buscarParaRecuperacion: ' .
                $e->getMessage()
            );

            return null;
        } finally {
            if ($cursor) {
                oci_free_statement($cursor);
            }

            if ($stmt) {
                oci_free_statement($stmt);
            }

            if ($conn) {
                oci_close($conn);
            }
        }
    }

    public function guardarContrasennaTemporal(
        int $consecutivo,
        string $hash
    ): bool {
        $sql = "BEGIN
                sp_guardar_contrasena_temporal(
                    :id,
                    :contrasena
                );
            END;";

        return $this->ejecutarCambioContrasennaOracle(
            $sql,
            $consecutivo,
            $hash
        );
    }

    public function actualizarContrasenna(
        int $consecutivo,
        string $hash
    ): bool {
        $sql = "BEGIN
                    sp_actualizar_contrasena(
                        :id,
                        :contrasena
                    );
                END;";

        return $this->ejecutarCambioContrasennaOracle(
            $sql,
            $consecutivo,
            $hash
        );
    }

    private function ejecutarCambioContrasennaOracle(
        string $sql,
        int $consecutivo,
        string $hash
    ): bool {
        $conn = null;
        $stmt = null;

        try {
            $conn = Database::getConnection();

            $stmt = oci_parse($conn, $sql);

            if (!$stmt) {
                throw new RuntimeException(
                    'No se pudo preparar la operacion.'
                );
            }

            oci_bind_by_name(
                $stmt,
                ':id',
                $consecutivo,
                -1,
                SQLT_INT
            );

            oci_bind_by_name(
                $stmt,
                ':contrasena',
                $hash
            );

            if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {
                $error = oci_error($stmt);
                throw new RuntimeException($error['message']);
            }

            if (!oci_commit($conn)) {
                $error = oci_error($conn);
                throw new RuntimeException($error['message']);
            }

            return true;
        } catch (Throwable $e) {
            if ($conn) {
                oci_rollback($conn);
            }

            error_log(
                'ejecutarCambioContrasennaOracle: ' .
                $e->getMessage()
            );

            return false;
        } finally {
            if ($stmt) {
                oci_free_statement($stmt);
            }

            if ($conn) {
                oci_close($conn);
            }
        }
    }
}