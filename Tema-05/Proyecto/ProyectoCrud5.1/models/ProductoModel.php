<?php

/*
    Clase: ProductoModel
    Descripción: Consultas SQL sobre las tablas productos y categorias
*/

class ProductoModel
{
    // Objeto de conexión mysqli recibido al crear el modelo
    public mysqli $conexion;

    // Método constructor sin encapsulamiento
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    /*
        Método: obtenerProductos
        Descripción: Obtiene todos los productos con el nombre de su categoría
        Devuelve: objeto mysqli_result
    */
    public function obtenerProductos(): mysqli_result
    {
        try {

            // Consulta sin datos del usuario: se usa query()
            $sql = '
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
                ORDER BY productos.id
            ';

            return $this->conexion->query($sql);

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerCategorias
        Descripción: Obtiene las categorías para el desplegable
        Devuelve: array asociativo con id y categoria
    */
    public function obtenerCategorias(): array
    {
        try {

            // Consulta sin datos del usuario: se usa query()
            $sql = 'SELECT id, nombre AS categoria FROM categorias ORDER BY nombre ASC';

            $resultado = $this->conexion->query($sql);

            return $resultado->fetch_all(MYSQLI_ASSOC);

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: createProducto
        Descripción: Añade un nuevo producto a la tabla productos
        Parámetros:
            - $producto: objeto de la clase Producto
    */
    public function createProducto(Producto $producto): bool
    {
        try {

            // 1. Preparar la consulta con marcadores ?
            $stmt = $this->conexion->prepare('
                INSERT INTO productos (id, nombre, descripcion, precio, stock, categoria_id)
                VALUES (null, ?, ?, ?, ?, ?)
            ');

            // 2. Vincular valores: s texto, d decimal, i entero
            $stmt->bind_param(
                'ssdii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id
            );

            // 3. Ejecutar la consulta
            return $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: readProducto
        Descripción: Obtiene en un objeto de la clase Producto los datos del producto a editar
        Parámetros:
            - $id: id del producto
        Devuelve:
            - Objeto de la clase Producto, o null si no existe
    */
    public function readProducto(int $id): ?Producto
    {
        try {

            // 1. Preparar la consulta
            $stmt = $this->conexion->prepare('
                SELECT id, nombre, descripcion, precio, stock, categoria_id
                FROM productos WHERE id = ? LIMIT 1
            ');

            // 2. Vincular el id
            $stmt->bind_param('i', $id);

            // 3. Ejecutar y devolver el producto
            $stmt->execute();
            return $stmt->get_result()->fetch_object('Producto');

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: readProductoDetalle
        Descripción: Obtiene los datos de un producto con el nombre de su categoría
        Parámetros:
            - $id: id del producto
        Devuelve:
            - Objeto con los datos del producto, o null si no existe
    */
    public function readProductoDetalle(int $id): ?object
    {
        try {

            // 1. Preparar la consulta con INNER JOIN
            $stmt = $this->conexion->prepare('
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
                WHERE productos.id = ?
                LIMIT 1
            ');

            // 2. Vincular el id
            $stmt->bind_param('i', $id);

            // 3. Ejecutar y devolver el producto
            $stmt->execute();
            return $stmt->get_result()->fetch_object();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: updateProducto
        Descripción: Actualiza los datos de un producto
        Parámetros:
            - $producto: objeto de la clase Producto
            - $id: id del producto
    */
    public function updateProducto(Producto $producto, int $id): bool
    {
        try {

            // 1. Preparar la consulta
            $stmt = $this->conexion->prepare('
                UPDATE productos SET
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    stock = ?,
                    categoria_id = ?
                WHERE id = ?
            ');

            // 2. Vincular valores: el id va al final
            $stmt->bind_param(
                'ssdiii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id,
                $id
            );

            // 3. Ejecutar la consulta
            return $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: deleteProducto
        Descripción: Elimina un producto de la tabla productos
        Parámetros:
            - $id: id del producto
    */
    public function deleteProducto(int $id): bool
    {
        try {

            // 1. Preparar la consulta
            $stmt = $this->conexion->prepare('DELETE FROM productos WHERE id = ? LIMIT 1');

            // 2. Vincular el id
            $stmt->bind_param('i', $id);

            // 3. Ejecutar la consulta
            return $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al eliminar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }


    /*
         Método: orderProductos
        Descripción: Ordena los productos según el criterio seleccionado
        Parámetros:
            - $criterio: número de columna por la que ordenar (1..6)
*/
    public function orderProductos(int $criterio): mysqli_result
    {
        try {
            // Columnas permitidas para ordenar
            $columnas = [
                1 => 'productos.id',
                2 => 'productos.nombre',
                3 => 'productos.descripcion',
                4 => 'categorias.nombre',
                5 => 'productos.stock',
                6 => 'productos.precio'
            ];

            // Comprobar que el criterio sea válido
            if (!isset($columnas[$criterio])) {
                throw new Exception('Criterio de ordenación no válido');
            }

            // Consulta ordenada
            $sql = "SELECT
            productos.id,
            productos.nombre,
            productos.descripcion,
            categorias.nombre AS categoria,
            productos.stock,
            productos.precio
            FROM productos
            INNER JOIN categorias
            ON productos.categoria_id = categorias.id
            ORDER BY " . $columnas[$criterio] . " ASC";

            $resultado = $this->conexion->query($sql);

            return $resultado;

        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }


        /*
        Método: filterProductos
        Descripción: Filtro para buscar cualquier producto
        Parámetros:
            - $expresion: texto que se quiere buscar 
        */    
    public function filterProductos(string $expresion): mysqli_result
    {
        try {
            // Consulta para buscar en los distintos campos
            $sql = "SELECT
            productos.id,
            productos.nombre,
            productos.descripcion,
            categorias.nombre AS categoria,
            productos.stock,
            productos.precio
            FROM productos
            INNER JOIN categorias
            ON productos.categoria_id = categorias.id
            WHERE CONCAT_WS(' ',
            productos.id,
            productos.nombre,
            productos.descripcion,
            categorias.nombre,
            productos.stock,
            productos.precio
            ) LIKE ?
            ORDER BY productos.id ASC";

            $stmt = $this->conexion->prepare($sql);

            // Añadir los comodines para buscar coincidencias
            $busqueda = '%' . $expresion . '%';

            $stmt->bind_param('s', $busqueda);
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
