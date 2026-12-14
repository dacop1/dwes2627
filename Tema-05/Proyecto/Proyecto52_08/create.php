<?php

/**
 * Controlador: create.php
 * 
 * Procesa el formulario de creación de nuevo producto (POST desde new.php).
 * Flujo:
 * 1. Recoge y sanitiza datos del $_POST
 * 2. Crea objeto Producto con los datos
 * 3. Inserta en BD vía modelo
 * 4. Muestra mensaje de éxito/error
 * 5. Recarga listado actualizado y muestra vista index
 */

declare(strict_types=1);

// --- CARGA DE DEPENDENCIAS ---
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// --- RECOGER Y SANITIZAR DATOS DEL FORMULARIO (POST) ---
// Operador ?? (null coalescing): valor por defecto null si no existe la clave
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;

// Conversión de tipos explícita con validación de vacío
// (float) e (int) convierten strings a número; null si vacío
$precio = isset($_POST['precio']) && $_POST['precio'] !== '' ? (float) $_POST['precio'] : null;
$stock = isset($_POST['stock']) && $_POST['stock'] !== '' ? (int) $_POST['stock'] : null;
$categoria_id = isset($_POST['categoria_id']) && $_POST['categoria_id'] !== '' ? (int) $_POST['categoria_id'] : null;

// --- CREAR ENTIDAD PRODUCTO ---
// id = null porque es auto_increment en BD
$producto = new Producto(
    null,           // id (auto)
    $nombre,
    $descripcion,
    $precio,
    $stock,
    $categoria_id
);

// --- CONEXIÓN Y MODELO ---
$db = new Conexion();
$productoModel = new ProductoModel($db->getConexion());

// --- INSERTAR EN BD ---
// createProducto devuelve bool (true si insertó)
if ($productoModel->createProducto($producto)) {
    $notify = 'Producto añadido correctamente';  // Variable para notify.partial.php
} else {
    $error = 'Error al añadir el nuevo producto'; // Variable para error.partial.php
}

// --- RECARGAR LISTADO ACTUALIZADO ---
$productos = $productoModel->obtenerProductos();

// --- MOSTRAR VISTA INDEX (con mensaje y tabla actualizada) ---
require_once __DIR__ . '/views/index.view.php';