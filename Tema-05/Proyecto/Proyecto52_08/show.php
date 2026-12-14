<?php

/*
    Controlador: show.php
    Descripción: Muestra los detalles de un producto en modo solo lectura
    Parámetros en URL (método GET):
        - id - producto que quiero mostrar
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

    // Obtiene el producto con el nombre de su categoría y sus etiquetas
    $producto = $productoModel->showProducto($id);

    // Carga la vista de detalle en modo solo lectura
    require_once __DIR__ . '/views/show.view.php';

} catch (Exception $e) {
    // Si ocurre un error en la conexión o en el modelo, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }
}
