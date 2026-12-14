<?php

/*
    Controlador: order.php
    Descripción: Muestra el listado de productos ordenado de forma ascendente por la columna elegida
    Parámetros en URL (método GET):
        - criterio - número de columna (1 id, 2 nombre, 3 descripción, 4 categoría, 5 etiquetas, 6 stock, 7 precio)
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

// Recoge el criterio de ordenación enviado por GET (por defecto 1: id)
$criterio = (int) ($_GET['criterio'] ?? 1);

// Nombres de las columnas para el mensaje de notificación
$nombres_criterio = [
    1 => 'Id',
    2 => 'Nombre',
    3 => 'Descripción',
    4 => 'Categoría',
    5 => 'Etiquetas',
    6 => 'Stock',
    7 => 'Precio'
];

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los productos ordenados (el modelo usa el criterio 1 si no es válido)
    $productos = $productoModel->orderProductos($criterio);

    // Define el mensaje indicando el criterio aplicado
    $notify = 'Productos ordenados por: ' . ($nombres_criterio[$criterio] ?? $nombres_criterio[1]);

    // Carga la vista principal con el listado ordenado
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
