<?php

/*
    Controlador: edit.php
    Descripción: Obtiene el producto indicado por GET y muestra el formulario de edición con sus datos precargados
    Parámetros en URL (método GET):
        - id - producto que quiero editar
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

    // Obtiene el producto a editar como objeto de la clase Producto
    $producto = $productoModel->readProducto($id);

    // Obtiene el array asociativo de categorías para generar el desplegable del formulario
    $categorias = $productoModel->obtenerCategorias();

    // Obtiene el array asociativo de etiquetas para generar el listado de checkboxes del formulario
    $etiquetas = $productoModel->obtenerEtiquetas();

    // Obtiene los ids de las etiquetas del producto para marcar sus checkboxes
    $etiquetasProducto = $productoModel->obtenerEtiquetasProducto($id);

    // Carga la vista con el formulario de edición precargado
    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    // Si ocurre un error en la conexión o en el modelo, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }
}
