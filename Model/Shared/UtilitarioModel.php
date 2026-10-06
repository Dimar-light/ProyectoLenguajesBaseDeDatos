<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function OpenDB()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Conexión a gamezonedb en el puerto 3307
    $conn = new mysqli("127.0.0.1", "root", "", "gamezonedb", 3307);
    
    // Asegurar compatibilidad de tildes y caracteres especiales
    $conn->set_charset("utf8mb4");

    return $conn;
}

function CloseDB($conn)
{
    if ($conn != null) {
        $conn->close();
    }
}

function AddError($error, $accion)
{
    try {
        $conn = OpenDB();

        $mensaje = $conn->real_escape_string($error->getMessage());
        
        // Soporta id_usuario, ConsecutivoUsuario y $_SESSION["usuario"]["consecutivo"]
        $idUsuario = $_SESSION["id_usuario"] ?? $_SESSION["ConsecutivoUsuario"] ?? $_SESSION["usuario"]["consecutivo"] ?? 0;

        $sql = "CALL spRegistrarError('$mensaje', '$accion', '$idUsuario')";
        $conn->query($sql);

        CloseDB($conn);
    } catch (Throwable $loggingException) {
        error_log('No fue posible registrar el error en base de datos: ' . $loggingException->getMessage());
    }
}

function PublicAssetUrl($ruta)
{
    $ruta = trim((string)$ruta);

    if ($ruta === '') {
        return '';
    }

    $baseFolder = '/ProyectoLenguajesBaseDeDatos/';

    if (preg_match('/^https?:\/\//i', $ruta) || str_starts_with($ruta, $baseFolder)) {
        return $ruta;
    }

    return $baseFolder . 'public/' . ltrim($ruta, '/');
}

function RegistrarProducto($nombre, $descripcion, $imagen, $precio, $existencia, $existenciaMin, $existenciaMax, $consCategoria, $tipoProducto)
{
    try {
        $conn = OpenDB();

        $nombreEscaped = $conn->real_escape_string($nombre);
        $descripcionEscaped = $conn->real_escape_string($descripcion);
        $imagenEscaped = $conn->real_escape_string($imagen);
        $tipoProductoEscaped = $conn->real_escape_string($tipoProducto);

        $sql = "CALL spRegistrarProducto(
                '$nombreEscaped', 
                '$descripcionEscaped', 
                '$imagenEscaped', 
                $precio, 
                $existencia, 
                $existenciaMin, 
                $existenciaMax, 
                $consCategoria, 
                '$tipoProductoEscaped'
            )";

        $respuesta = $conn->query($sql);
        CloseDB($conn);
        return $respuesta;

    } catch (Exception $e) {
        AddError($e, "RegistrarProducto");
        return false;
    }
}

function ConsultarProductos()
{
    try {
        $conn = OpenDB();

        $sql = "CALL spConsultarProductos()";
        $resultado = $conn->query($sql);
        $datos = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        CloseDB($conn);
        return $datos;

    } catch (Exception $e) {
        AddError($e, "ConsultarProductos");
        return [];
    }
}

function ConsultarCategorias()
{
    try {
        $conn = OpenDB();

        $sql = "CALL spConsultarCategorias()";
        $resultado = $conn->query($sql);
        $datos = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        CloseDB($conn);
        return $datos;

    } catch (Exception $e) {
        AddError($e, "ConsultarCategorias");
        return [];
    }
}
?>