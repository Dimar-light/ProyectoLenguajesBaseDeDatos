<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shop/ProductoModel.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shared/UtilitarioModel.php';

    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }

    function ObtenerCatalogoTienda(): array
    {
        return ConsultarCatalogoTiendaModel();
    }

    function ObtenerMapaCategoriasTienda(?array $categoriasYaConsultadas = null): array
    {
        return ConsultarMapaCategoriasTiendaModel($categoriasYaConsultadas);
    }

    function ObtenerProductoDetalle(int $consProducto)
    {
        return ConsultarProductoModel($consProducto);
    }

    function ObtenerProductosActivosTienda(): array
    {
        return ConsultarProductosActivosModel();
    }

    function ObtenerProductosRelacionados(array $productos, int $consCategoria, int $consProductoExcluir, int $limite = 4): array
    {
        $relacionados = array_filter(
            $productos,
            fn($p) => (int)($p['cons_categoria'] ?? 0) === $consCategoria
                      && (int)$p['cons_producto'] !== $consProductoExcluir
        );

        return array_slice($relacionados, 0, $limite);
    }
?>