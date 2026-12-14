<?php

/*
    Controlador: filter.php
    Descripción: Muestra los productos que contienen la expresión de búsqueda en alguno de sus campos
    Parámetros en URL (método GET):
        - expresion - texto a buscar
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

// Recoge la expresión de búsqueda enviada por GET, sin espacios al principio ni al final
$expresion = trim($_GET['expresion'] ?? '');

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los productos que coinciden con la expresión
    $productos = $productoModel->filterProductos($expresion);

    // Define el mensaje indicando la expresión filtrada (se escapa porque la escribe el usuario)
    $notify = 'Productos filtrados por: ' . htmlspecialchars($expresion, ENT_QUOTES, 'UTF-8');

    // Carga la vista principal con el listado filtrado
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
