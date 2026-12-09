<?php

/*
    Controlador: filter.php
    Descripción: Filtra los productos que coincidan con la expresión de búsqueda
    Parámetros en URL (método GET):
        - expresion - texto a buscar
*/

declare(strict_types=1);

require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Obtengo la expresión de búsqueda
    $expresion = isset($_GET['expresion']) && is_string($_GET['expresion'])
        ? trim($_GET['expresion'])
        : '';

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->conexion);

    // Obtener productos filtrados
    $productos = $productoModel->filterProductos($expresion);

    $notify = 'Productos filtrados por: ' . $expresion;

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}
