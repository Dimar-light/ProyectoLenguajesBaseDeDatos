<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shared/UtilitarioModel.php';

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
}