<?php

/**
 * Controlador: delete.php
 * 
 * Elimina un producto por ID (GET desde botón eliminar en index.view.php).
 * Incluye manejo de errores con try-catch-finally y validación de ID.
 * Flujo:
 * 1. Valida y obtiene ID desde $_GET
 * 2. Elimina producto vía modelo
 * 3. Muestra mensaje éxito/error
 * 4. Recarga listado y muestra index
 * 5. finally: cierra conexión siempre
 */

declare(strict_types=1);

// --- CARGA DE DEPENDENCIAS ---
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

try {
    // --- VALIDAR Y OBTENER ID (GET) ---
    // Casting a int para sanitizar: "5" -> 5, "abc" -> 0
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;

    // Validación básica: ID debe ser > 0
    if (!$id) {
        throw new Exception('Id de producto no válido');
    }

    // --- CONEXIÓN Y MODELO ---
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // --- ELIMINAR PRODUCTO ---
    // deleteProducto devuelve bool
    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'Error al eliminar el producto';
    }

    // --- RECARGAR LISTADO ACTUALIZADO ---
    $productos = $productoModel->obtenerProductos();

    // --- MOSTRAR INDEX CON MENSAJE ---
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    // Captura cualquier excepción (validación, BD, etc.)
    // Muestra vista de error genérica (error.view.php)
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // SIEMPRE se ejecuta: cerrar conexión aunque haya error
    if (isset($db)) {
        $db->cerrarConexion();
    }
}