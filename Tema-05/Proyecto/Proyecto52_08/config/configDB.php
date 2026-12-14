<?php

/**
 * Archivo de configuración de la base de datos
 * 
 * Define las constantes necesarias para establecer la conexión con MySQL/MariaDB.
 * Estas constantes son utilizadas por la clase Conexion para conectarse a la BD.
 */

// Servidor donde se encuentra la base de datos (localhost = misma máquina)
define('DB_HOST', 'localhost');

// Nombre de la base de datos a utilizar
define('DB_NAME', 'dwes_tienda');

// Usuario de la base de datos (root por defecto en XAMPP)
define('DB_USER', 'root');

// Contraseña del usuario (vacía por defecto en XAMPP)
define('DB_PASS', '');

?>