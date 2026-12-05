<?php

require_once __DIR__ . '/Model/Shop/ProductoModel.php';

$categorias = ConsultarCategoriasModel();
$productos = ConsultarProductosModel();
$activos = ConsultarProductosActivosModel();
$producto = ConsultarProductoModel(21);

echo '<h1>GameZone - Prueba de productos Oracle</h1>';

echo '<p>Categorias registradas: '
    . count($categorias) . '</p>';

echo '<p>Productos registrados: '
    . count($productos) . '</p>';

echo '<p>Productos activos: '
    . count($activos) . '</p>';

echo '<h2>Producto ID 21</h2>';

echo '<pre>';
echo htmlspecialchars(
    print_r($producto, true),
    ENT_QUOTES,
    'UTF-8'
);
echo '</pre>';