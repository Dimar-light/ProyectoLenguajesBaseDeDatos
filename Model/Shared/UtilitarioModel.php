<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function OpenDB()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
 
    // Conexión a Azure (producción) 
    // $conn = mysqli_init();
    // mysqli_ssl_set($conn, null, null, null, null, null);
    // mysqli_real_connect(
    //     $conn,
    //     "gamezone.mysql.database.azure.com",
    //     "gamezone123",
    //     "ProyectoWeb!2026",
    //     "gamezonedb",
    //     3306,
    //     null,
    //     MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT
    // );
 
    // Conexión local (XAMPP) 
    $conn = new mysqli("127.0.0.1", "root", "", "gamezonedb", 3306);
 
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
        $idUsuario = isset($_SESSION["ConsecutivoUsuario"]) ? $_SESSION["ConsecutivoUsuario"] : 0;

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

    if (preg_match('/^https?:\/\//i', $ruta) || str_starts_with($ruta, '/AvanzadaWebProyecto/')) {
        return $ruta;
    }

    return '/AvanzadaWebProyecto/public/' . ltrim($ruta, '/');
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