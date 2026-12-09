<?php

/*
    Controlador: delete.php
    Descripción: Elimina un producto de la tabla productos a partir de su id
    Parámetros en URL (método GET):
        - id - producto que quiero eliminar
*/

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {

    // 1. Obtengo el id del producto desde la URL
    $id = (int) ($_GET['id'] ?? 0);

    // 2. Crear conexión
    $db = new Conexion();

    // 3. Crear el modelo pasándole la conexión
    $productoModel = new ProductoModel($db->conexion);

    // 4. Eliminar el producto y preparar el mensaje
    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'Error al eliminar el producto';
    }

    // 5. Obtengo de nuevo los productos para la vista
    $productos = $productoModel->obtenerProductos();

    // 6. Carga de la vista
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
