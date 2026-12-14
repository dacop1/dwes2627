<?php

/*
    Controlador: update.php
    Descripción: Recoge los datos del formulario de edición, actualiza el producto y sus etiquetas y muestra el listado actualizado
    Parámetros en URL (método GET):
        - id - producto que quiero actualizar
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

// Recoge el nombre enviado por POST (o null si no existe)
$nombre = $_POST['nombre'] ?? null;
// Recoge la descripción enviada por POST (o null si no existe)
$descripcion = $_POST['descripcion'] ?? null;
// Recoge el precio enviado por POST y lo convierte a float
$precio = isset($_POST['precio']) ? (float) $_POST['precio'] : null;
// Recoge el stock enviado por POST y lo convierte a int
$stock = isset($_POST['stock']) ? (int) $_POST['stock'] : null;
// Recoge el ID de la categoría enviado por POST y lo convierte a int
$categoria_id = isset($_POST['categoria_id']) ? (int) $_POST['categoria_id'] : null;
// Recoge el array de IDs de etiquetas enviadas por POST (o un array vacío si no existe)
$etiquetas = $_POST['etiquetas'] ?? [];

// Instancia un objeto Producto con los datos recogidos del formulario y el id de la URL
$producto = new Producto(
    $id,
    $nombre,
    $descripcion,
    $precio,
    $stock,
    $categoria_id
);

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Actualiza el producto en la BD y define el mensaje de notificación o de error según el resultado
    if ($productoModel->updateProducto($producto, $id, $etiquetas)) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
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
