<?php

declare(strict_types=1);

/**
 * Clase ProductoModel - Capa de acceso a datos (Data Access Layer / Repository)
 * 
 * Encapsula toda la lógica SQL para operaciones CRUD sobre la tabla 'productos'.
 * Utiliza inyección de dependencias: recibe la conexión mysqli en el constructor.
 * Todas las consultas usan sentencias preparadas (prepared statements) para
 * prevenir inyección SQL y mejorar rendimiento.
 * 
 * Manejo de errores: captura mysqli_sql_exception y relanza como Exception genérica
 * con mensaje amigable, preservando la excepción original para debugging.
 */

class ProductoModel
{
    // Conexión a BD inyectada (no la crea, la recibe)
    private mysqli $conexion;

    /**
     * Constructor: inyección de dependencias de la conexión mysqli.
     * 
     * @param mysqli $conexion Objeto de conexión ya establecido (desde clase Conexion)
     */
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    // ============================================================
    // MÉTODOS DE LECTURA (SELECT)
    // ============================================================

    /**
     * Obtiene todos los productos con su categoría (JOIN).
     * 
     * Realiza un INNER JOIN entre 'productos' y 'categorias' para mostrar
     * el nombre de la categoría en lugar del ID. Ordena por ID ascendente.
     * 
     * @return mysqli_result Objeto resultado con filas: id, nombre, descripcion, categoria, stock, precio
     * @throws Exception Si hay error en la consulta SQL
     */
    public function obtenerProductos(): mysqli_result
    {
        try {
            $sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,  -- Alias para mostrar nombre legible
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id
            ';

            // query() ejecuta directamente (sin parámetros) y devuelve mysqli_result
            return $this->conexion->query($sql);

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Obtiene todas las categorías para poblar el <select> del formulario.
     * 
     * Consulta simple sin parámetros, ordenada alfabéticamente por nombre.
     * Devuelve array asociativo listo para usar en foreach de la vista.
     * 
     * @return array Array de arrays: [ ['id' => 1, 'categoria' => 'Informática'], ... ]
     * @throws Exception Si hay error en la consulta SQL
     */
    public function obtenerCategorias(): array
    {
        try {
            $sql = "SELECT id, nombre as categoria FROM categorias ORDER BY nombre ASC";

            // Sin parámetros -> query() directo (no prepare)
            $resultado = $this->conexion->query($sql);

            // fetch_all(MYSQLI_ASSOC) devuelve TODAS las filas como array asociativo
            return $resultado->fetch_all(MYSQLI_ASSOC);
            
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // ============================================================
    // MÉTODOS CRUD - CREATE
    // ============================================================

    /**
     * Inserta un nuevo producto en la base de datos.
     * 
     * Usa sentencia preparada (prepare/bind_param/execute) para seguridad.
     * El ID se pasa como NULL (auto_increment en BD).
     * Tipos de bind_param: s=string, d=double/float, i=integer
     * Orden: nombre(s), descripcion(s), precio(d), stock(i), categoria_id(i) -> 'ssdii'
     * 
     * @param Producto $producto Objeto con datos del nuevo producto (id debe ser null)
     * @return bool True si se insertó correctamente
     * @throws Exception Si hay error en la inserción
     */
    public function createProducto(Producto $producto): bool
    {
        try {
            $prepare_sql = '
                INSERT INTO productos (
                    id,
                    nombre,
                    descripcion,
                    precio,
                    stock,
                    categoria_id
                ) VALUES (null, ?, ?, ?, ?, ?)
            ';

            // Preparar sentencia: devuelve objeto mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincular parámetros: 'ssdii' = string, string, double, int, int
            $stmt->bind_param(
                'ssdii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id    
            );

            // Ejecutar la inserción
            return $stmt->execute();

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 
    }

    // ============================================================
    // MÉTODOS CRUD - READ (uno solo)
    // ============================================================

    /**
     * Obtiene un producto por su ID (para editar o mostrar detalles).
     * 
     * Usa prepared statement con parámetro 'i' (integer) para el ID.
     * fetch_object('Producto') mapea directamente la fila a un objeto
     * de la clase Producto (requiere que los nombres de columnas coincidan
     * con las propiedades de la clase).
     * 
     * @param int $id ID del producto a buscar
     * @return Producto|null Objeto Producto con datos, o null si no existe
     * @throws Exception Si hay error en la consulta SQL
     */
    public function readProducto(int $id): ?Producto
    {
        try {
            $prepare_sql = '
                SELECT id, nombre, descripcion, precio, stock, categoria_id 
                FROM productos WHERE id = ? LIMIT 1;
            ';

            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincular ID como entero ('i')
            $stmt->bind_param('i', $id);   

            $stmt->execute();

            // Mapear fila a objeto Producto (clase debe existir y coincidir columnas)
            return $stmt->get_result()->fetch_object('Producto');

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al leer el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 
    }

    // ============================================================
    // MÉTODOS CRUD - UPDATE
    // ============================================================

    /**
     * Actualiza los datos de un producto existente.
     * 
     * Prepared statement con 6 parámetros: 5 datos + 1 ID en WHERE.
     * Tipos: 'ssdiii' = string, string, double, int, int, int
     * IMPORTANTE: El WHERE usa el $id pasado como parámetro (no $producto->id)
     * para evitar cambios de ID accidental.
     * 
     * @param Producto $producto Objeto con nuevos datos
     * @param int      $id       ID del producto a actualizar (clave WHERE)
     * @return bool True si se actualizó correctamente
     * @throws Exception Si hay error en la actualización
     */
    public function updateProducto(Producto $producto, int $id): bool
    {
        try {
            $prepare_sql = '
                UPDATE productos SET
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    stock = ?,
                    categoria_id = ?
                WHERE id = ?
            ';

            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincular: 5 campos del producto + ID en WHERE
            $stmt->bind_param('ssdiii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id,
                $id
            );

            return $stmt->execute();

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 
    }

    // ============================================================
    // MÉTODOS CRUD - DELETE
    // ============================================================

    /**
     * Elimina un producto por su ID.
     * 
     * Prepared statement simple con 1 parámetro entero.
     * LIMIT 1 por seguridad (evita borrado masivo si hay duplicados).
     * 
     * @param int $id ID del producto a eliminar
     * @return bool True si se eliminó correctamente
     * @throws Exception Si hay error en la eliminación (ej: FK constraint)
     */
    public function deleteProducto(int $id): bool
    {
        try {
            $prepare_sql = 'DELETE FROM productos WHERE id = ? LIMIT 1';

            $stmt = $this->conexion->prepare($prepare_sql);

            $stmt->bind_param('i', $id);

            return $stmt->execute();

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al eliminar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // ============================================================
    // MÉTODOS ADICIONALES: ORDENACIÓN Y FILTRADO
    // ============================================================

    /**
     * Obtiene productos ordenados por una columna específica.
     * 
     * El criterio es un número (1-6) que corresponde a la posición
     * de la columna en el SELECT (ORDER BY posición).
     * Valida que el criterio esté en rango 1-6, por defecto usa 1 (ID).
     * 
     * ADVERTENCIA: Usa ORDER BY $criterio directamente en SQL (no es parámetro
     * preparable). La validación previa (1-6) mitiga inyección SQL.
     * 
     * @param int $criterio Número de columna (1=Id, 2=Nombre, 3=Descripción, 4=Categoría, 5=Stock, 6=Precio)
     * @return mysqli_result Productos ordenados
     * @throws Exception Si hay error en la consulta
     */
    public function orderProductos(int $criterio): mysqli_result
    {
        try {
            // Validar rango permitido (1-6)
            if ($criterio < 1 || $criterio > 6) {
                $criterio = 1; // Por defecto ordenar por ID
            }

            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY $criterio ASC
            ";

            return $this->conexion->query($sql);

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Busca productos que contengan la expresión en cualquiera de sus campos.
     * 
     * Usa CONCAT_WS para concatenar todos los campos buscables con separador
     * y luego aplica LIKE con comodines %expresion%.
     * Prepared statement para el parámetro de búsqueda (seguro).
     * 
     * @param string $expresion Texto a buscar (puede estar vacío = todos)
     * @return mysqli_result Productos que coinciden
     * @throws Exception Si hay error en la consulta
     */
    public function filterProductos(string $expresion): mysqli_result
    {
        try {
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE CONCAT_WS(
                    ' ',
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre,
                    productos.stock,
                    productos.precio
                ) LIKE ?
                ORDER BY productos.id ASC
            ";

            $stmt = $this->conexion->prepare($sql);

            // Agregar comodines % al inicio y final para búsqueda parcial
            $expresion = '%' . $expresion . '%';
            $stmt->bind_param('s', $expresion);

            $stmt->execute();

            return $stmt->get_result();

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}