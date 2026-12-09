<?php

/*
    Controlador: index.php
    Descripción: Muestra todos los productos
*/

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {

    // 1. Crear conexión
    $db = new Conexion();

    // 2. Crear el modelo pasándole la conexión
    $productoModel = new ProductoModel($db->conexion);

    // 3. Obtengo todos los productos (objeto mysqli_result)
    $productos = $productoModel->obtenerProductos();

    // 4. Carga de la vista
    include __DIR__ . '/views/index.view.php';

} catch (Exception $e) {

    // Si hay un error, cargo la vista de error
    include __DIR__ . '/views/error.view.php';

} finally {

    // Cerrar la conexión si se llegó a crear
    if (isset($db)) {
        $db->cerrarConexion();
    }
}
