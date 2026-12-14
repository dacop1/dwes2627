<?php

declare(strict_types=1);

/**
 * Clase Conexion - Patrón Singleton para gestionar la conexión a MySQL
 * 
 * Encapsula la lógica de conexión a la base de datos usando mysqli.
 * Utiliza inyección de dependencias a través de las constantes definidas en configDB.php.
 * Configura mysqli para lanzar excepciones en caso de error (modo estricto).
 */
class Conexion
{
    // --- Constantes de configuración (se obtienen de configDB.php) ---
    private const HOST = DB_HOST;        // Servidor de BD (ej: localhost)
    private const USUARIO = DB_USER;     // Usuario de BD (ej: root)
    private const PASSWORD = DB_PASS;    // Contraseña de BD
    private const BASE_DATOS = DB_NAME;  // Nombre de la BD (ej: dwes_tienda)

    // --- Propiedad: objeto mysqli para la conexión activa ---
    private mysqli $conexion;

    /**
     * Constructor: establece la conexión con la base de datos al instanciar la clase.
     * 
     * Configura mysqli en modo estricto (lanza excepciones en errores).
     * Establece el charset a utf8mb4 para soporte completo de Unicode (emojis, etc.).
     * Si falla la conexión, lanza una Exception con mensaje descriptivo.
     * 
     * @throws Exception Si no se puede conectar a la base de datos
     */
    public function __construct()
    {
        try {
            // Habilitar reporte de errores estricto: convierte warnings/errors en excepciones
            // MYSQLI_REPORT_ERROR  - reporta errores
            // MYSQLI_REPORT_STRICT - lanza excepciones en lugar de warnings
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            // Crear nueva conexión mysqli usando las constantes de configuración
            $this->conexion = new mysqli(
                self::HOST,
                self::USUARIO,
                self::PASSWORD,
                self::BASE_DATOS
            );

            // Establecer juego de caracteres a utf8mb4 (soporte completo Unicode)
            $this->conexion->set_charset('utf8mb4');

        } catch (mysqli_sql_exception $e) {
            // Capturar cualquier error de conexión SQL y relanzar como Exception genérica
            // con un mensaje más amigable para el usuario final
            throw new Exception(
                'Error al conectar con la base de datos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e  // Excepción anterior (para debugging/traza completa)
            );
        }
    }

    /**
     * Getter para obtener el objeto de conexión mysqli.
     * 
     * Permite inyectar la conexión en otras clases (ej: ProductoModel)
     * sin exponer los detalles de configuración.
     * 
     * @return mysqli Objeto de conexión activa a la base de datos
     */
    public function getConexion(): mysqli
    {
        return $this->conexion;
    }

    /**
     * Cierra explícitamente la conexión con la base de datos.
     * 
     * Útil para liberar recursos inmediatamente, aunque PHP cierra
     * automáticamente las conexiones al finalizar el script.
     * 
     * @return void
     */
    public function cerrarConexion(): void
    {
        $this->conexion->close();
    }
}