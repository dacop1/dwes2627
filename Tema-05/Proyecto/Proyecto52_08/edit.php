<?php

/**
 * Controlador: edit.php
 * 
 * Muestra el formulario pre-relleno con datos del producto a editar (GET).
 * Recibe el ID por query string: edit.php?id=5
 * Flujo:
 * 1. Obtiene ID desde $_GET
 * 2. Conecta a BD y busca producto por ID
 * 3. Renderiza vista edit.view.php con $producto (objeto) y $id
 */

declare(strict_types=1);

// --- CARGA DE DEPENDENCIAS ---
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// --- OBTENER ID DESDE URL (GET) ---
// $_GET['id'] viene de enlace en index.view.php: <a href="edit.php?id=<?= $producto->id ?>">
$id = $_GET['id'] ?? null; 

// --- CONEXIÓN Y MODELO ---
$db = new Conexion();
$productoModel = new ProductoModel($db->getConexion());

// --- BUSCAR PRODUCTO POR ID ---
// readProducto devuelve objeto Producto mapeado desde BD (o null si no existe)
$producto = $productoModel->readProducto($id);

// --- RENDERIZAR VISTA EDICIÓN ---
// La vista usa $producto->propiedad para rellenar value="" de cada input
// y $id para el action del form: update.php?id=5
require_once __DIR__ . '/views/edit.view.php';