<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shared/UtilitarioModel.php';

class UsuarioModel
{

    public function validarLogin($correo, $contrasenna)
    {
        try {
            $conn = OpenDB();

            $correoEscapado = $conn->real_escape_string($correo);
            $claveEscapada = $conn->real_escape_string($contrasenna);

            $sql = "CALL spValidarLogin('$correoEscapado', '$claveEscapada')";
            $response = $conn->query($sql);

            $usuario = null;
            if ($response && $fila = $response->fetch_assoc()) {
                $usuario = $fila;
            }

            CloseDB($conn);
            return $usuario;
        } catch (Exception $ex) {
            AddError($ex, "validarLogin");
            return null;
        }
    }

    private function limpiarResultadosPendientes(mysqli $connection): void
    {
        while ($connection->more_results() && $connection->next_result()) {
            $pendingResult = $connection->store_result();
            if ($pendingResult instanceof mysqli_result) {
                $pendingResult->free();
            }
        }
    }

  public function buscarPorCorreo(string $correo): ?array
{
    $connection = null;

    try {
        $connection = OpenDB();
        
        $sql = "SELECT u.consecutivo, u.identificacion, u.nombre, u.correoElectronico, 
                       u.contrasenna, u.requiereCambioContrasenna, u.estado, u.consecutivoRol,
                       r.descripcion AS rolDescripcion
                FROM usuario u
                INNER JOIN rol r ON r.consecutivo = u.consecutivoRol
                WHERE u.correoElectronico = ?
                LIMIT 1";

        $statement = $connection->prepare($sql);

        if (!$statement) {
            throw new RuntimeException('No fue posible preparar la consulta de inicio de sesión.');
        }

        $statement->bind_param('s', $correo);
        $statement->execute();
        $result = $statement->get_result();
        $usuario = $result ? $result->fetch_assoc() : null;

        $statement->close();
        CloseDB($connection);

        if ($usuario && !isset($usuario['rolDescripcion'])) {
            $usuario['rolDescripcion'] = ((int)$usuario['consecutivoRol'] === 1) ? 'Administrador' : 'Cliente';
        }

        return $usuario ?: null;

    } catch (Throwable $exception) {
        if ($connection instanceof mysqli) {
            CloseDB($connection);
        }
        if (function_exists('AddError')) {
            AddError($exception, 'buscarPorCorreo');
        }
        return null;
    }
}

    public function buscarParaRecuperacion(string $correo): ?array
    {
        $connection = null;

        try {
            $connection = OpenDB();
            $statement = $connection->prepare('CALL spValidarCorreoRecuperacion(?)');

            if (!$statement) {
                throw new RuntimeException('No fue posible preparar la recuperación de contraseña.');
            }

            $statement->bind_param('s', $correo);
            $statement->execute();
            $result = $statement->get_result();
            $usuario = $result ? $result->fetch_assoc() : null;

            $statement->close();
            $this->limpiarResultadosPendientes($connection);
            CloseDB($connection);

            return $usuario ?: null;
        } catch (Throwable $exception) {
            if ($connection instanceof mysqli) {
                CloseDB($connection);
            }
            AddError($exception, 'buscarParaRecuperacion');
            return null;
        }
    }

    public function guardarContrasennaTemporal(string $correo, string $passwordHash): bool
    {
        $connection = null;

        try {
            $connection = OpenDB();
            $statement = $connection->prepare('CALL spGuardarContrasennaTemporal(?, ?)');

            if (!$statement) {
                throw new RuntimeException('No fue posible guardar la contraseña temporal.');
            }

            $statement->bind_param('ss', $correo, $passwordHash);
            $statement->execute();
            $statement->close();

            $this->limpiarResultadosPendientes($connection);
            CloseDB($connection);

            return true;
        } catch (Throwable $exception) {
            if ($connection instanceof mysqli) {
                CloseDB($connection);
            }
            AddError($exception, 'guardarContrasennaTemporal');
            return false;
        }
    }

    public function actualizarContrasenna(int $consecutivoUsuario, string $passwordHash): bool
    {
        $connection = null;

        try {
            $connection = OpenDB();
            $statement = $connection->prepare('CALL spActualizarContrasennaUsuario(?, ?)');

            if (!$statement) {
                throw new RuntimeException('No fue posible preparar el cambio de contraseña.');
            }

            $statement->bind_param('is', $consecutivoUsuario, $passwordHash);
            $statement->execute();
            $statement->close();

            $this->limpiarResultadosPendientes($connection);
            CloseDB($connection);

            return true;
        } catch (Throwable $exception) {
            if ($connection instanceof mysqli) {
                CloseDB($connection);
            }
            AddError($exception, 'actualizarContrasenna');
            return false;
        }
    }
}