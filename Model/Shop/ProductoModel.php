<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/Model/Shared/UtilitarioModel.php';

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

    function ConsultarCatalogoTiendaModel(): array
    {
        try
        {
            $conn = OpenDB();

            // Productos activos
            $sql = "CALL spConsultarProductosActivos()";
            $response = $conn -> query($sql);

            $productos = [];
            while($fila = $response -> fetch_assoc())
            {
                $productos[] = $fila;
            }

            // Limpiar resultados pendientes del stored procedure antes de la siguiente consulta
            while ($conn->more_results() && $conn->next_result()) {
                $pending = $conn->store_result();
                if ($pending instanceof mysqli_result) {
                    $pending->free();
                }
            }

            // Categorías
            $sql = "CALL spConsultarCategorias()";
            $response = $conn -> query($sql);

            $categorias = [];
            while($fila = $response -> fetch_assoc())
            {
                $fila['nombre_categoria'] = NormalizarNombreCategoriaTienda(
                    (string) ($fila['nombre_categoria'] ?? '')
                );
                $categorias[] = $fila;
            }

            CloseDB($conn);

            return [
                'productos'  => $productos,
                'categorias' => $categorias,
            ];
        }
        catch(Exception $e)
        {
            AddError($e, 'ConsultarCatalogoTiendaModel');
            return ['productos' => [], 'categorias' => []];
        }
    }

    function NormalizarNombreCategoriaTienda(string $nombreCategoria): string
    {
        $nombreOriginal = trim($nombreCategoria);
        $clave = function_exists('mb_strtolower')
            ? mb_strtolower($nombreOriginal, 'UTF-8')
            : strtolower($nombreOriginal);

        $traducciones = [
            'videojuegos' => 'Videojuegos',
            'accesorios' => 'Accesorios',
            'consolas' => 'Consolas',
            'merchandising' => 'Mercancía',
            'merchandise' => 'Mercancía',
        ];

        return $traducciones[$clave] ?? $nombreOriginal;
    }

    function ConsultarCategoriasTiendaModel(): array
    {
        $categorias = ConsultarCategoriasModel();

        foreach ($categorias as &$categoria) {
            $categoria['nombre_categoria'] = NormalizarNombreCategoriaTienda(
                (string) ($categoria['nombre_categoria'] ?? '')
            );
        }

        unset($categoria);

        return $categorias;
    }

    function ConsultarMapaCategoriasTiendaModel(?array $categoriasYaConsultadas = null): array
    {
        $categorias = $categoriasYaConsultadas ?? ConsultarCategoriasTiendaModel();
        $mapa = [];

        foreach ($categorias as $categoria) {
            $clave = function_exists('mb_strtolower')
                ? mb_strtolower(trim((string) ($categoria['nombre_categoria'] ?? '')), 'UTF-8')
                : strtolower(trim((string) ($categoria['nombre_categoria'] ?? '')));

            $mapa[$clave] = [
                'id' => (int) ($categoria['cons_categoria'] ?? 0),
                'nombre' => (string) ($categoria['nombre_categoria'] ?? ''),
            ];
        }

        return $mapa;
    }
?>