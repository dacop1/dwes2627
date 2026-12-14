<?php

/**
 * Controlador Principal: index.php
 * 
 * Punto de entrada de la aplicación. Muestra el listado completo de productos.
 * Flujo:
 * 1. Carga dependencias (config, clases, modelo)
 * 2. Establece conexión a BD
 * 3. Obtiene todos los productos vía modelo
 * 4. Carga la vista (index.view.php) que renderiza la tabla HTML
 * 5. Cierra conexión
 */

declare(strict_types=1);

// --- CARGA DE DEPENDENCIAS ---
// Configuración de BD (constantes DB_HOST, DB_NAME, etc.)
require_once 'config/configDB.php';
// Clase para gestionar conexión mysqli
require_once 'class/Conexion.php';
// Entidad Producto (clase simple con propiedades públicas)
require_once 'class/Producto.php';
// Modelo con lógica SQL (CRUD, ordenación, filtrado)
require_once 'models/ProductoModel.php';

// --- CONEXIÓN A BASE DE DATOS ---
// Instancia Conexion -> en su constructor conecta a MySQL
$db = new Conexion();

// --- INICIALIZAR MODELO ---
// Inyección de dependencias: pasamos la conexión mysqli al modelo
// El modelo NO crea la conexión, la recibe (principio DIP)
$productoModel = new ProductoModel($db->getConexion());

// --- OBTENER DATOS ---
// Llama al modelo para traer todos los productos con JOIN a categorías
// Devuelve un objeto mysqli_result (iterable en la vista)
$productos = $productoModel->obtenerProductos();

// --- RENDERIZAR VISTA ---
// La vista recibe $productos (mysqli_result) y lo itera con fetch_object()
require_once __DIR__ . '/views/index.view.php';

// --- LIMPIEZA ---
// Cerrar conexión explícitamente (buena práctica, aunque PHP lo hace al finalizar)
$db->cerrarConexion();