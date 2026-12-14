<?php

/*
    Controlador: delete.php
    Descripción: Elimina un producto de la BD y muestra el listado actualizado
    Parámetros en URL (método GET):
        - id - producto que quiero eliminar
*/

// Activa el tipado estricto
declare(strict_types=1);

// Incluye la configuración de la base de datos
require_once 'config/configDB.php';
// Incluye la clase de conexión a la base de datos
require_once 'class/Conexion.php';
// Incluye la entidad Producto
require_once 'class/Producto.php';
// Incluye el modelo de acceso a datos de productos
require_once 'models/ProductoModel.php';

// Recoge el id del producto enviado por GET y lo convierte a int
$id = (int) ($_GET['id'] ?? 0);

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Elimina el producto y define el mensaje de notificación o de error según el resultado
    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'No se ha encontrado el producto a eliminar';
    }

    // Obtiene de nuevo la lista actualizada de productos para mostrarla en la tabla
    $productos = $productoModel->obtenerProductos();

    // Carga la vista principal con el listado y el mensaje resultante
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    // Si ocurre un error en la conexión o en el modelo, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }
}
