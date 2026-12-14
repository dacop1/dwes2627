<?php

/**
 * Controlador: order.php
 * 
 * Ordena el listado de productos por una columna específica (GET).
 * Recibe criterio numérico (1-6) y valida contra lista blanca.
 * Flujo:
 * 1. Obtiene y valida criterio desde $_GET
 * 2. Busca nombre legible del criterio para mensaje
 * 3. Obtiene productos ordenados vía modelo
 * 4. Muestra listado con notificación
 */

declare(strict_types=1);

// --- CARGA DE DEPENDENCIAS ---
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

try {
    // --- OBTENER Y VALIDAR CRITERIO (GET) ---
    // Casting a int: "2" -> 2, "abc" -> 0
    $criterio = isset($_GET['criterio']) ? (int) $_GET['criterio'] : 1;

    // Lista blanca: mapeo número -> nombre legible (para mensaje y validación)
    $nombresCriterio = [
        1 => 'Id',
        2 => 'Nombre',
        3 => 'Descripción',
        4 => 'Categoría',
        5 => 'Stock',
        6 => 'Precio'
    ];

    // Validar que criterio existe en lista blanca (previene inyección en ORDER BY)
    if (!isset($nombresCriterio[$criterio])) {
        throw new Exception('Criterio de ordenación no válido');
    }

    // --- CONEXIÓN Y MODELO ---
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // --- OBTENER PRODUCTOS ORDENADOS ---
    // orderProductos valida internamente también (1-6), pero validamos aquí antes
    $productos = $productoModel->orderProductos($criterio);
    
    // Mensaje para notify.partial.php
    $notify = 'Productos ordenados por: ' . $nombresCriterio[$criterio];

    // --- MOSTRAR INDEX ---
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}