<?php

/*
    Controlador: update.php
    Descripción: Actualiza los detalles de un producto
    Parámetros en URL (método GET):
        - id - producto que quiero actualizar
*/

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

// 1. Obtengo el id del producto desde la URL
$id = (int) ($_GET['id'] ?? 0);

// 2. Recoger datos del formulario
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$precio = $_POST['precio'] ?? null;
$stock = $_POST['stock'] ?? null;
$categoria_id = (int) ($_POST['categoria_id'] ?? 0);

try {

    // 3. Crear conexión
    $db = new Conexion();

    // 4. Crear el modelo pasándole la conexión
    $productoModel = new ProductoModel($db->conexion);

    // 5. Crear un objeto de la clase Producto a partir de los datos del formulario
    $producto = new Producto(null, $nombre, $descripcion, $precio, $stock, $categoria_id);

    // 6. Actualizar el producto y preparar el mensaje
    if ($productoModel->updateProducto($producto, $id)) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
    }

    // 7. Obtengo de nuevo los productos para la vista
    $productos = $productoModel->obtenerProductos();

    // 8. Carga de la vista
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
