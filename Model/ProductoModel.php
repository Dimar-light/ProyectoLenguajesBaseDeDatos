<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/UtilitarioModel.php';

    function ConsultarCategoriasModel()
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarCategorias()";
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
            AddError($e, 'ConsultarCategoriasModel');
            return [];
        }
    }

    function ValidarNombreProductoModel($nombreProducto,$consProducto)
    {
        try
        {
            $conn = OpenDB();

            $nombreProducto = $conn -> real_escape_string($nombreProducto);

            $sql = "CALL spValidarNombreProducto(
                        '$nombreProducto',
                        '$consProducto'
                    )";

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
            AddError($e, 'ValidarNombreProductoModel');
            return null;
        }
    }

    function RegistrarProductoModel(
        $nombreProducto,
        $descripcionProducto,
        $imagen,
        $precio,
        $existencia,
        $existenciaMin,
        $existenciaMax,
        $consCategoria,
        $tipoProducto
    )
    {
        try
        {
            $conn = OpenDB();

            $nombreProducto = $conn -> real_escape_string($nombreProducto);
            $descripcionProducto = $conn -> real_escape_string($descripcionProducto);
            $imagen = $conn -> real_escape_string($imagen);
            $tipoProducto = $conn -> real_escape_string($tipoProducto);

            $sql = "CALL spRegistrarProducto(
                        '$nombreProducto',
                        '$descripcionProducto',
                        '$imagen',
                        '$precio',
                        '$existencia',
                        '$existenciaMin',
                        '$existenciaMax',
                        '$consCategoria',
                        '$tipoProducto'
                    )";

            $response = $conn -> query($sql);

            CloseDB($conn);
            return $response;
        }
        catch(Exception $e)
        {
            AddError($e, 'RegistrarProductoModel');
            return false;
        }
    }

    function ConsultarProductosModel()
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarProductos()";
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
            AddError($e, 'ConsultarProductosModel');
            return [];
        }
    }

    function ConsultarProductoModel($consProducto)
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarProducto('$consProducto')";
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
            AddError($e, 'ConsultarProductoModel');
            return null;
        }
    }

    function ActualizarProductoModel(
        $consProducto,
        $nombreProducto,
        $descripcionProducto,
        $imagen,
        $precio,
        $existencia,
        $existenciaMin,
        $existenciaMax,
        $consCategoria,
        $tipoProducto
    )
    {
        try
        {
            $conn = OpenDB();

            $nombreProducto = $conn -> real_escape_string($nombreProducto);
            $descripcionProducto = $conn -> real_escape_string($descripcionProducto);
            $imagen = $conn -> real_escape_string($imagen);
            $tipoProducto = $conn -> real_escape_string($tipoProducto);

            $sql = "CALL spActualizarProducto(
                        '$consProducto',
                        '$nombreProducto',
                        '$descripcionProducto',
                        '$imagen',
                        '$precio',
                        '$existencia',
                        '$existenciaMin',
                        '$existenciaMax',
                        '$consCategoria',
                        '$tipoProducto'
                    )";

            $response = $conn -> query($sql);

            CloseDB($conn);
            return $response;
        }
        catch(Exception $e)
        {
            AddError($e, 'ActualizarProductoModel');
            return false;
        }
    }

    function CambiarEstadoProductoModel($consProducto,$estado)
    {
        try
        {
            $conn = OpenDB();

            $estado = $conn -> real_escape_string($estado);

            $sql = "CALL spCambiarEstadoProducto(
                        '$consProducto',
                        '$estado'
                    )";

            $response = $conn -> query($sql);

            CloseDB($conn);
            return $response;
        }
        catch(Exception $e)
        {
            AddError($e, 'CambiarEstadoProductoModel');
            return false;
        }
    }

    function ConsultarProductosActivosModel()
    {
        try
        {
            $conn = OpenDB();

            $sql = "CALL spConsultarProductosActivos()";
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
            AddError($e, 'ConsultarProductosActivosModel');
            return [];
        }
    }
?>