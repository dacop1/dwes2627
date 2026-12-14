<?php

/**
 * Controlador: update.php
 * 
 * Procesa el formulario de edición de producto (POST desde edit.php).
 * Recibe ID por GET (action="update.php?id=5") y datos por POST.
 * Flujo:
 * 1. Obtiene ID desde $_GET
 * 2. Recoge datos del $_POST
 * 3. Crea objeto Producto con nuevos datos
 * 4. Actualiza en BD vía modelo (updateProducto)
 * 5. Recarga listado y muestra vista index
 * 
 * NOTA: Falta validación de datos y manejo de errores (try-catch)
 */

declare(strict_types=1);

// --- CARGA DE DEPENDENCIAS ---
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// --- OBTENER ID DESDE URL (GET) ---
// Viene en action="update.php?id=5" del formulario en edit.view.php
$id = $_GET['id'] ?? null; 

// --- RECOGER DATOS DEL FORMULARIO (POST) ---
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$precio = $_POST['precio'] ?? null;
$stock = $_POST['stock'] ?? null;
$categoria_id = $_POST['categoria_id'] ?? null;

// TODO: Validar y sanitizar datos (campos obligatorios, tipos, rangos)

// --- CREAR ENTIDAD CON NUEVOS DATOS ---
// id = null (no se actualiza el ID, se usa el $id del WHERE)
$producto = new Producto(
    null,
    $nombre,
    $descripcion,
    $precio,
    $stock,
    $categoria_id
);

// --- CONEXIÓN Y MODELO ---
$db = new Conexion();
$productoModel = new ProductoModel($db->getConexion());

// --- ACTUALIZAR EN BD ---
// updateProducto(Producto $producto, int $id) -> bool
// Usa $id para el WHERE, no $producto->id
$producto = $productoModel->updateProducto($producto, $id);

// --- RECARGAR LISTADO Y MOSTRAR INDEX ---
$productos = $productoModel->obtenerProductos();
require_once __DIR__ . '/views/index.view.php';