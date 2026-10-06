<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shared/UtilitarioModel.php';

    function ConsultarRolesModel()
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarRoles()";
            $response = $conn -> query($sql);

            $datos = [];
            while($fila = $response -> fetch_assoc())
            {
                $datos[] = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            AddError($e, 'ConsultarRolesModel');
            return [];
        }
    }

    function ValidarCorreoUsuarioModel($correoElectronico)
    {
        try
        {
            $conn = OpenDB();

            $correoElectronico = $conn -> real_escape_string($correoElectronico);

            $sql = "CALL spValidarCorreoUsuario('$correoElectronico')";
            $response = $conn -> query($sql);

            $datos = null;
            while($fila = $response -> fetch_assoc())
            {
                $datos = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            AddError($e, 'ValidarCorreoUsuarioModel');
            return null;
        }
    }

    function RegistrarUsuarioAdminModel($nombre,$correoElectronico,$contrasenna,$telefono,$consecutivoRol)
    {
        try
        {
            $conn = OpenDB();

            $nombre = $conn -> real_escape_string($nombre);
            $correoElectronico = $conn -> real_escape_string($correoElectronico);
            $contrasenna = $conn -> real_escape_string($contrasenna);
            $telefono = $conn -> real_escape_string($telefono);

            $sql = "CALL spRegistrarUsuarioAdmin(
                        '$nombre',
                        '$correoElectronico',
                        '$contrasenna',
                        '$telefono',
                        '$consecutivoRol'
                    )";

            $response = $conn -> query($sql);

            CloseDB($conn);
            return $response;
        }
        catch(Exception $e)
        {
            AddError($e, 'RegistrarUsuarioAdminModel');
            return false;
        }
    }

    function ConsultarUsuariosModel()
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarUsuarios()";
            $response = $conn -> query($sql);

            $datos = [];
            while($fila = $response -> fetch_assoc())
            {
                $datos[] = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            AddError($e, 'ConsultarUsuariosModel');
            return [];
        }
    }

    function ConsultarUsuarioModel($consecutivo)
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarUsuario('$consecutivo')";
            $response = $conn -> query($sql);

            $datos = null;
            while($fila = $response -> fetch_assoc())
            {
                $datos = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            AddError($e, 'ConsultarUsuarioModel');
            return null;
        }
    }

    function ActualizarUsuarioModel($consecutivo,$nombre,$consecutivoRol)
    {
        try
        {
            $conn = OpenDB();

            $nombre = $conn -> real_escape_string($nombre);

            $sql = "CALL spActualizarUsuario(
                        '$consecutivo',
                        '$nombre',
                        '$consecutivoRol'
                    )";

            $response = $conn -> query($sql);

            CloseDB($conn);
            return $response;
        }
        catch(Exception $e)
        {
            AddError($e, 'ActualizarUsuarioModel');
            return false;
        }
    }

    function CambiarEstadoUsuarioModel($consecutivo,$estado)
    {
        try
        {
            $conn = OpenDB();

            $estado = $conn -> real_escape_string($estado);

            $sql = "CALL spCambiarEstadoUsuario(
                        '$consecutivo',
                        '$estado'
                    )";

            $response = $conn -> query($sql);

            CloseDB($conn);
            return $response;
        }
        catch(Exception $e)
        {
            AddError($e, 'CambiarEstadoUsuarioModel');
            return false;
        }
    }
?>