<?php

require_once __DIR__ . '/../Shared/Database.php';
require_once __DIR__ . '/../Shared/UtilitarioModel.php';

// ==========================================
// FUNCIONES AUXILIARES PARA ORACLE
// ==========================================

function VerificarResultadoProductoOracle($resultado, $recurso)
{
    if ($resultado === false) {
        $error = oci_error($recurso);

        throw new RuntimeException(
            $error['message'] ?? 'Error en Oracle'
        );
    }
}

function ConsultarCursorProductoOracle(
    $sql,
    $parametros = []
) {
    $conn = null;
    $stmt = null;
    $cursor = null;

    try {
        $conn = Database::getConnection();
        $stmt = oci_parse($conn, $sql);
        VerificarResultadoProductoOracle($stmt, $conn);
        foreach ($parametros as $nombre => &$valor) {
            VerificarResultadoProductoOracle(
                oci_bind_by_name($stmt, $nombre, $valor),
                $stmt
            );
        }
        unset($valor);
        $cursor = oci_new_cursor($conn);
        VerificarResultadoProductoOracle($cursor, $conn);
        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':resultado',
                $cursor,
                -1,
                OCI_B_CURSOR
            ),
            $stmt
        );
        VerificarResultadoProductoOracle(
            oci_execute($stmt, OCI_NO_AUTO_COMMIT),
            $stmt
        );
        VerificarResultadoProductoOracle(
            oci_execute($cursor, OCI_NO_AUTO_COMMIT),
            $cursor
        );
        $datos = [];
        while ($fila = oci_fetch_assoc($cursor)) {
            $datos[] = $fila;
        }
        return $datos;
    } catch (Throwable $e) {
        error_log(
            'ConsultarCursorProductoOracle: ' .
            $e->getMessage()
        );
        return [];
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

function EjecutarCambioProductoOracle(
    $sql,
    $parametros
) {
    $conn = null;
    $stmt = null;

    try {
        $conn = Database::getConnection();

        $stmt = oci_parse($conn, $sql);
        VerificarResultadoProductoOracle($stmt, $conn);

        foreach ($parametros as $nombre => &$valor) {
            VerificarResultadoProductoOracle(
                oci_bind_by_name($stmt, $nombre, $valor),
                $stmt
            );
        }

        unset($valor);

        VerificarResultadoProductoOracle(
            oci_execute($stmt, OCI_NO_AUTO_COMMIT),
            $stmt
        );

        VerificarResultadoProductoOracle(
            oci_commit($conn),
            $conn
        );

        return true;

    } catch (Throwable $e) {

        if ($conn) {
            oci_rollback($conn);
        }

        error_log(
            'EjecutarCambioProductoOracle: ' .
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

// ==========================================
// ADAPTACION DE CAMPOS ORACLE A PHP
// ==========================================

function AdaptarProductoOracle(array $fila): array
{
    return [
        'cons_producto' =>
            (int)($fila['consProducto'] ?? 0),

        'nombre_producto' =>
            $fila['nombreProducto'] ?? '',

        'descripcion_producto' =>
            $fila['descripcionProducto'] ?? '',

        'precio' =>
            (float)($fila['precio'] ?? 0),

        'existencia' =>
            (int)($fila['existencia'] ?? 0),

        'existencia_min' =>
            (int)($fila['existenciaMin'] ?? 0),

        'existencia_max' =>
            (int)($fila['existenciaMax'] ?? 0),

        'cons_categoria' =>
            (int)($fila['consCategoria'] ?? 0),

        'nombre_categoria' =>
            $fila['categoria'] ?? '',

        'tipo_producto' =>
            $fila['tipoProducto'] ?? '',

        'imagen' =>
            $fila['imagen'] ?? '',

        'estado' =>
            $fila['estado'] ?? ''
    ] + $fila;
}

// ==========================================
// CONSULTAR CATEGORIAS
// ==========================================

function ConsultarCategoriasModel()
{
    $datos = ConsultarCursorProductoOracle(
        'BEGIN sp_consultar_categorias(:resultado); END;'
    );

    $categorias = [];

    foreach ($datos as $fila) {

        $categorias[] = [
            'cons_categoria' =>
                (int)($fila['consecutivo'] ?? 0),

            'nombre_categoria' =>
                $fila['descripcion'] ?? '',

            'estado' =>
                $fila['estado'] ?? ''
        ] + $fila;
    }

    return $categorias;
}

// ==========================================
// VALIDAR NOMBRE DUPLICADO
// ==========================================

function ValidarNombreProductoModel(
    $nombreProducto,
    $consProducto
) {
    $conn = null;
    $stmt = null;

    try {
        $conn = Database::getConnection();

        $sql = 'BEGIN
                    sp_validar_producto(
                        :nombre,
                        :id,
                        :total
                    );
                END;';

        $stmt = oci_parse($conn, $sql);
        VerificarResultadoProductoOracle($stmt, $conn);

        $total = 0;

        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':nombre',
                $nombreProducto
            ),
            $stmt
        );

        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':id',
                $consProducto,
                -1,
                SQLT_INT
            ),
            $stmt
        );

        VerificarResultadoProductoOracle(
            oci_bind_by_name(
                $stmt,
                ':total',
                $total,
                -1,
                SQLT_INT
            ),
            $stmt
        );

        VerificarResultadoProductoOracle(
            oci_execute($stmt, OCI_NO_AUTO_COMMIT),
            $stmt
        );

        return $total > 0;

    } catch (Throwable $e) {

        error_log(
            'ValidarNombreProductoModel: ' .
            $e->getMessage()
        );

        // Impedir el registro si falla la validacion.
        return true;

    } finally {

        if ($stmt) {
            oci_free_statement($stmt);
        }

        if ($conn) {
            oci_close($conn);
        }
    }
}

// ==========================================
// REGISTRAR PRODUCTO
// ==========================================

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
) {
    $sql = 'BEGIN
                sp_registrar_producto(
                    :nombre,
                    :descripcion,
                    :imagen,
                    :precio,
                    :existencia,
                    :minimo,
                    :maximo,
                    :categoria,
                    :tipo
                );
            END;';

    return EjecutarCambioProductoOracle(
        $sql,
        [
            ':nombre' => $nombreProducto,
            ':descripcion' => $descripcionProducto,
            ':imagen' => $imagen,
            ':precio' => $precio,
            ':existencia' => $existencia,
            ':minimo' => $existenciaMin,
            ':maximo' => $existenciaMax,
            ':categoria' => $consCategoria,
            ':tipo' => $tipoProducto
        ]
    );
}

// ==========================================
// CONSULTAR TODOS LOS PRODUCTOS
// ==========================================

function ConsultarProductosModel()
{
    $datos = ConsultarCursorProductoOracle(
        'BEGIN sp_consultar_productos(:resultado); END;'
    );

    return array_map('AdaptarProductoOracle', $datos);
}

// ==========================================
// CONSULTAR PRODUCTO ESPECIFICO
// ==========================================

function ConsultarProductoModel($consProducto)
{
    $sql = 'BEGIN
                sp_consultar_producto(
                    :id,
                    :resultado
                );
            END;';

    $datos = ConsultarCursorProductoOracle(
        $sql,
        [':id' => $consProducto]
    );

    return isset($datos[0])
        ? AdaptarProductoOracle($datos[0])
        : null;
}

// ==========================================
// ACTUALIZAR PRODUCTO
// ==========================================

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
) {
    $sql = 'BEGIN
                sp_actualizar_producto(
                    :id,
                    :nombre,
                    :descripcion,
                    :imagen,
                    :precio,
                    :existencia,
                    :minimo,
                    :maximo,
                    :categoria,
                    :tipo
                );
            END;';

    return EjecutarCambioProductoOracle(
        $sql,
        [
            ':id' => $consProducto,
            ':nombre' => $nombreProducto,
            ':descripcion' => $descripcionProducto,
            ':imagen' => $imagen,
            ':precio' => $precio,
            ':existencia' => $existencia,
            ':minimo' => $existenciaMin,
            ':maximo' => $existenciaMax,
            ':categoria' => $consCategoria,
            ':tipo' => $tipoProducto
        ]
    );
}

// ==========================================
// CAMBIAR ESTADO DEL PRODUCTO
// ==========================================

function CambiarEstadoProductoModel(
    $consProducto,
    $estado
) {
    $sql = 'BEGIN
                sp_cambiar_estado_producto(
                    :id,
                    :estado
                );
            END;';

    return EjecutarCambioProductoOracle(
        $sql,
        [
            ':id' => $consProducto,
            ':estado' => $estado
        ]
    );
}

// ==========================================
// CONSULTAR PRODUCTOS ACTIVOS
// ==========================================

function ConsultarProductosActivosModel()
{
    $datos = ConsultarCursorProductoOracle(
        'BEGIN
            sp_consultar_productos_activos(:resultado);
         END;'
    );

    return array_map('AdaptarProductoOracle', $datos);
}

// ==========================================
// CATALOGO DE LA TIENDA
// ==========================================

function ConsultarCatalogoTiendaModel(): array
{
    return [
        'productos' => ConsultarProductosActivosModel(),
        'categorias' => ConsultarCategoriasTiendaModel()
    ];
}

// ==========================================
// NORMALIZAR NOMBRE DE CATEGORIA
// ==========================================

function NormalizarNombreCategoriaTienda(
    string $nombreCategoria
): string {

    $nombreOriginal = trim($nombreCategoria);

    $clave = function_exists('mb_strtolower')
        ? mb_strtolower($nombreOriginal, 'UTF-8')
        : strtolower($nombreOriginal);

    $traducciones = [
        'videojuegos' => 'Videojuegos',
        'accesorios' => 'Accesorios',
        'consolas' => 'Consolas',
        'merchandising' => 'Mercancía',
        'merchandise' => 'Mercancía'
    ];

    return $traducciones[$clave] ?? $nombreOriginal;
}

// ==========================================
// CONSULTAR CATEGORIAS DE LA TIENDA
// ==========================================

function ConsultarCategoriasTiendaModel(): array
{
    $categorias = ConsultarCategoriasModel();

    foreach ($categorias as &$categoria) {

        $categoria['nombre_categoria'] =
            NormalizarNombreCategoriaTienda(
                (string)($categoria['nombre_categoria'] ?? '')
            );
    }

    unset($categoria);

    return $categorias;
}

// ==========================================
// MAPA DE CATEGORIAS
// ==========================================

function ConsultarMapaCategoriasTiendaModel(
    ?array $categoriasYaConsultadas = null
): array {

    $categorias = $categoriasYaConsultadas
        ?? ConsultarCategoriasTiendaModel();

    $mapa = [];

    foreach ($categorias as $categoria) {

        $nombre = trim(
            (string)($categoria['nombre_categoria'] ?? '')
        );

        $clave = function_exists('mb_strtolower')
            ? mb_strtolower($nombre, 'UTF-8')
            : strtolower($nombre);

        $mapa[$clave] = [
            'id' => (int)($categoria['cons_categoria'] ?? 0),
            'nombre' => $nombre
        ];
    }

    return $mapa;
}
