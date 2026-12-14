<?php

/**
 * Controlador: filter.php
 * 
 * Filtra productos por texto de búsqueda (GET desde formulario en menu.partial.php).
 * Busca coincidencias en TODOS los campos visibles (ID, nombre, descripción, categoría, stock, precio).
 * Flujo:
 * 1. Obtiene expresión desde $_GET (string, por defecto vacío = todos)
 * 2. Filtra productos vía modelo (CONCAT_WS + LIKE)
 * 3. Muestra resultados con notificación
 */

declare(strict_types=1);

// --- CARGA DE DEPENDENCIAS ---
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

try {
    // --- OBTENER EXPRESIÓN DE BÚSQUEDA (GET) ---
    // Viene del input name="expresion" en menu.partial.php
    // Por defecto string vacía -> filterProductos devuelve todos
    $expresion = $_GET['expresion'] ?? '';

    // --- CONEXIÓN Y MODELO ---
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // --- FILTRAR PRODUCTOS ---
    // filterProductos usa CONCAT_WS para buscar en todos los campos a la vez
    $productos = $productoModel->filterProductos($expresion);
    $notify = 'Productos filtrados por: ' . $expresion;

    // --- MOSTRAR INDEX CON RESULTADOS ---
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}