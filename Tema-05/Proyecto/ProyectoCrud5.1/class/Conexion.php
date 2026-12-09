<?php

/*
    Clase: Conexion
    Descripción: Establece la conexión con la base de datos dwes_tienda
    Caracteristicas: POO sin encapsulamiento.
*/

class Conexion
{
    // Objeto de conexión
    public mysqli $conexion;

    // Método constructor sin encapsulamiento
    public function __construct()
    {
        // Configurar mysqli para lanzar excepciones
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        // Establecer conexión con los datos de config/configDB.php
        $this->conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Establecer juego de caracteres
        $this->conexion->set_charset('utf8mb4');
    }

    // Cerrar la conexión con la base de datos
    public function cerrarConexion(): void
    {
        $this->conexion->close();
    }
}
