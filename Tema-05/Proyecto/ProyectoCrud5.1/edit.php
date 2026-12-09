<?php

/*
    Controlador: edit.php
    Descripción: Muestra un formulario con los detalles del producto seleccionado
    Parámetros en URL (método GET):
        - id - producto que quiero editar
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

    // 4. Obtener el producto a editar
    $producto = $productoModel->readProducto($id);
    if (!$producto) {
    throw new Exception('El producto no existe');
    }

    // 5. Obtener las categorías para el desplegable
    $categorias = $productoModel->obtenerCategorias();

    // 6. Carga de la vista
    include __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {

    // Si hay un error, cargo la vista de error
    include __DIR__ . '/views/error.view.php';

} finally {

    // Cerrar la conexión si se llegó a crear
    if (isset($db)) {
        $db->cerrarConexion();
    }
}
