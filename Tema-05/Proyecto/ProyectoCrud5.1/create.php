<?php

/*
    Controlador: create.php
    Descripción: Añade un nuevo producto a la tabla productos
*/

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

// 1. Recoger datos del formulario
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$precio = $_POST['precio'] ?? null;
$stock = $_POST['stock'] ?? null;
$categoria_id = (int) ($_POST['categoria_id'] ?? 0);

try {

    // 2. Crear conexión
    $db = new Conexion();

    // 3. Crear el modelo pasándole la conexión
    $productoModel = new ProductoModel($db->conexion);

    // 4. Crear un objeto de la clase Producto a partir de los datos del formulario
    $producto = new Producto(null, $nombre, $descripcion, $precio, $stock, $categoria_id);

    // 5. Añadir el producto y preparar el mensaje
    if ($productoModel->createProducto($producto)) {
        $notify = 'Producto añadido correctamente';
    } else {
        $error = 'Error al añadir el nuevo producto';
    }

    // 6. Obtengo de nuevo los productos para la vista
    $productos = $productoModel->obtenerProductos();

    // 7. Carga de la vista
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
