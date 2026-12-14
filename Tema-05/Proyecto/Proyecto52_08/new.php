<?php

/**
 * Controlador: new.php
 * 
 * Muestra el formulario en blanco para crear un nuevo producto (GET).
 * Flujo:
 * 1. Carga dependencias
 * 2. Conecta a BD y obtiene lista de categorías (para el <select>)
 * 3. Crea objeto Producto vacío (valores null)
 * 4. Renderiza vista new.view.php con $categorias y $producto
 */

declare(strict_types=1);

// --- CARGA DE DEPENDENCIAS ---
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// --- CONEXIÓN Y MODELO ---
$db = new Conexion();
$productoModel = new ProductoModel($db->getConexion());

// --- OBTENER CATEGORÍAS PARA EL SELECT ---
// Necesario para poblar dinámicamente el <select> de categoría en el formulario
$categorias = $productoModel->obtenerCategorias();

// --- CREAR OBJETO PRODUCTO VACÍO ---
// Todos los campos a null -> formulario limpio sin valores previos
$producto = new Producto();

// --- RENDERIZAR VISTA FORMULARIO ---
// La vista usa $categorias (array) para el <select> y $producto (objeto) para values
require_once __DIR__ . '/views/new.view.php';