
<?php

class Database
{
    public static function getConnection()
    {
        $config = require 'C:/Oracle/gamezone_config.php';

        putenv('TNS_ADMIN=' . $config['wallet']);

        $connection = @oci_connect(
            $config['usuario'],
            $config['contrasena'],
            $config['servicio'],
            'AL32UTF8'
        );

        if (!$connection) {
            $error = oci_error();

            throw new RuntimeException(
                $error['message']
            );
        }

        // Configurar la sesion de Oracle
        $comandos = [
            'ALTER SESSION DISABLE PARALLEL DML',
            'ALTER SESSION DISABLE PARALLEL QUERY'
        ];

        foreach ($comandos as $sql) {

            $stmt = oci_parse($connection, $sql);

            if (!$stmt) {

                $error = oci_error($connection);

                oci_close($connection);

                throw new RuntimeException(
                    $error['message']
                );
            }

            if (!oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {

                $error = oci_error($stmt);

                oci_free_statement($stmt);
                oci_close($connection);

                throw new RuntimeException(
                    $error['message']
                );
            }

            oci_free_statement($stmt);
        }

        return $connection;
    }
}
