<?php

// Activa el tipado estricto
declare(strict_types=1);

/*
    Clase: ProductoModel
    Descripción: Modelo que gestiona las operaciones CRUD sobre la tabla productos
*/
class ProductoModel
{
    // Manejador de la conexión a la base de datos
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        // Almacena la conexión recibida en la propiedad privada
        $this->conexion = $conexion;
    }

    public function obtenerProductos(): PDOStatement
    {
        try {

            // Consulta SQL para obtener todos los productos con su categoría asociada, así como las etiquetas asociadas a cada producto, ordenados por ID
            $sql = "
               SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio,
                    (
                        SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                        FROM productos_etiquetas
                        INNER JOIN etiquetas
                            ON productos_etiquetas.etiqueta_id = etiquetas.id
                        WHERE productos_etiquetas.producto_id = productos.id
                    ) AS etiquetas
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id ASC
            ";

            // Cambia el modo de fetch por defecto a objetos anónimos (stdClass).
            // Debe hacerse ANTES de query(): el PDOStatement hereda el modo en el momento de crearse
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            // Ejecuta la consulta directa y devuelve el objeto PDOStatement
            return $this->conexion->query($sql);

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new RuntimeException(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function obtenerCategorias(): array
    {
        try {

            // Consulta SQL para obtener todas las categorías ordenadas por nombre
            $sql = "SELECT id, nombre as categoria FROM categorias ORDER BY nombre ASC";

            
            // Establecer tipo fectch para obtener un array asociativo con id => categoria
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            // Ejecuta la consulta directa al no requerir parámetros de entrada
            $resultado = $this->conexion->query($sql);
            

            // Con FETCH_KEY_PAIR, fetchAll() devuelve [id => categoria, ...]
            return $resultado->fetchAll();

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta de categorías
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function obtenerEtiquetas(): array
    {
        try {

            // Consulta SQL para obtener todas las etiquetas ordenadas por nombre
            $sql = "SELECT id, nombre as etiqueta FROM etiquetas ORDER BY nombre ASC";

            // Modo de fetch KEY_PAIR (id => etiqueta); se fija antes de query() para que el
            // PDOStatement lo herede (si se fija después, no afecta a la sentencia ya creada)
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            // Ejecuta la consulta directa al no requerir parámetros de entrada
            $resultado = $this->conexion->query($sql);

            // Devuelve [id => etiqueta, ...]
            return $resultado->fetchAll();

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta de etiquetas
            throw new Exception(
                'Error al obtener las etiquetas: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function createProducto(Producto $producto, array $etiquetas):bool
    {

        try {

            // Desactiva el autocommit: los cambios no son definitivos hasta llamar a commit()
            $this->conexion->beginTransaction();

            // Plantilla SQL parametrizada para insertar un nuevo producto
            $prepare_sql = '
            INSERT INTO productos (
                nombre,
                descripcion,
                precio,
                stock,
                categoria_id
            ) VALUES ( 
                :nombre, 
                :descripcion, 
                :precio, 
                :stock, 
                :categoria_id
            )
        ';
        
        // Prepara la sentencia SQL y obtiene el objeto PDOStatement
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincula con bindValue() el VALOR actual de cada dato al marcador con nombre (:nombre...).
        // El tercer argumento indica el tipo PDO. El precio se envía como PARAM_STR porque PDO
        // no tiene tipo decimal y así se evitan errores de redondeo de float en columnas DECIMAL.
        $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
        $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);
        $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);
        $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);

        // Ejecuta la sentencia preparada
        $stmt->execute();

        // Obtiene el ID autogenerado del producto recién insertado (necesario para la tabla intermedia).
        // Es válido dentro de la transacción aunque todavía no se haya hecho commit.
        $producto_id = (int) $this->conexion->lastInsertId();

        // Inserta las etiquetas asociadas al producto en la tabla intermedia productos_etiquetas
        $insert_etiqueta_sql = '
            INSERT INTO productos_etiquetas (producto_id, etiqueta_id)
            VALUES (:producto_id, :etiqueta_id)
        ';
        $stmt_etiqueta = $this->conexion->prepare($insert_etiqueta_sql);
        
        // Aquí se usa bindParam() (vincula por REFERENCIA a la variable, no a su valor):
        // la sentencia se prepara una vez y se ejecuta varias veces cambiando solo la variable
        $stmt_etiqueta->bindParam(':producto_id', $producto_id, PDO::PARAM_INT);
        $etiqueta_id_param = 0;
        $stmt_etiqueta->bindParam(':etiqueta_id', $etiqueta_id_param, PDO::PARAM_INT);

        // Una ejecución (una fila en productos_etiquetas) por cada etiqueta seleccionada
        foreach ($etiquetas as $etiqueta_id) {
            $etiqueta_id_param = (int) $etiqueta_id;
            $stmt_etiqueta->execute();
        }

        // Confirma la transacción: producto y etiquetas se hacen permanentes a la vez
        $this->conexion->commit();

        return true;

        } catch (PDOException $e) {
            // PDOException la lanza PDO (ERRMODE_EXCEPTION) ante cualquier fallo SQL.
            // Revierte la transacción: se descarta el producto y las etiquetas ya insertadas.
            // Se comprueba inTransaction() porque rollBack() sin transacción activa lanza otra excepción
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }
            
            // Relanza una excepción descriptiva si falla la inserción
            throw new RuntimeException(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function readProducto(int $id): ?Producto
    {
        try {

            // Consulta preparada con marcador con nombre: el id viene de la URL (dato externo)
            $prepare_sql = '
                SELECT id, nombre, descripcion, precio, stock, categoria_id
                FROM productos
                WHERE id = :id
                LIMIT 1
            ';

            // Prepara la sentencia, vincula el id como entero y la ejecuta
            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Cada fila se convierte directamente en un objeto de la clase Producto
            $stmt->setFetchMode(PDO::FETCH_CLASS, 'Producto');
            $producto = $stmt->fetch();

            // fetch() devuelve false si no hay ninguna fila: se traduce a null
            return $producto === false ? null : $producto;

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new RuntimeException(
                'Error al leer el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function obtenerEtiquetasProducto(int $id): array
    {
        try {

            // Consulta preparada: sólo interesa la columna etiqueta_id
            $prepare_sql = '
                SELECT etiqueta_id
                FROM productos_etiquetas
                WHERE producto_id = :id
            ';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // FETCH_COLUMN devuelve un array plano con los valores de la primera columna
            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new RuntimeException(
                'Error al obtener las etiquetas del producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function updateProducto(Producto $producto, int $id, array $etiquetas): bool
    {
        try {

            // Desactiva el autocommit: los cambios no son definitivos hasta llamar a commit()
            $this->conexion->beginTransaction();

            // Actualiza los datos del producto. update_up se pone a mano porque la columna
            // no tiene ON UPDATE CURRENT_TIMESTAMP
            $update_sql = '
                UPDATE productos SET
                    nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    stock = :stock,
                    categoria_id = :categoria_id,
                    update_up = CURRENT_TIMESTAMP
                WHERE id = :id
            ';

            $stmt = $this->conexion->prepare($update_sql);
            $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);
            $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);
            $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Borra las etiquetas anteriores del producto
            $stmt_delete = $this->conexion->prepare('DELETE FROM productos_etiquetas WHERE producto_id = :id');
            $stmt_delete->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt_delete->execute();

            // Inserta las etiquetas recibidas en la tabla intermedia productos_etiquetas
            $insert_etiqueta_sql = '
                INSERT INTO productos_etiquetas (producto_id, etiqueta_id)
                VALUES (:producto_id, :etiqueta_id)
            ';
            $stmt_etiqueta = $this->conexion->prepare($insert_etiqueta_sql);

            // bindParam() vincula por REFERENCIA: se prepara una vez y se ejecuta N veces
            // cambiando sólo la variable $etiqueta_id_param
            $stmt_etiqueta->bindParam(':producto_id', $id, PDO::PARAM_INT);
            $etiqueta_id_param = 0;
            $stmt_etiqueta->bindParam(':etiqueta_id', $etiqueta_id_param, PDO::PARAM_INT);

            // Una ejecución (una fila en productos_etiquetas) por cada etiqueta seleccionada
            foreach ($etiquetas as $etiqueta_id) {
                $etiqueta_id_param = (int) $etiqueta_id;
                $stmt_etiqueta->execute();
            }

            // Confirma la transacción: producto y etiquetas se hacen permanentes a la vez
            $this->conexion->commit();

            return true;

        } catch (PDOException $e) {

            // Revierte la transacción: se descarta cualquier cambio realizado.
            // Se comprueba inTransaction() porque rollBack() sin transacción activa lanza otra excepción
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            // Relanza una excepción descriptiva si falla la actualización
            throw new RuntimeException(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function showProducto(int $id): ?object
    {
        try {

            // Misma consulta que obtenerProductos() pero filtrada por id con un marcador
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio,
                    (
                        SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                        FROM productos_etiquetas
                        INNER JOIN etiquetas
                            ON productos_etiquetas.etiqueta_id = etiquetas.id
                        WHERE productos_etiquetas.producto_id = productos.id
                    ) AS etiquetas
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE productos.id = :id
            ";

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Lee la fila como objeto stdClass; fetch() devuelve false si no existe y se traduce a null
            $producto = $stmt->fetch(PDO::FETCH_OBJ);

            return $producto === false ? null : $producto;

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new RuntimeException(
                'Error al mostrar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function deleteProducto(int $id): bool
    {
        try {

            $stmt = $this->conexion->prepare('DELETE FROM productos WHERE id = :id LIMIT 1');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // rowCount() indica cuántas filas se han borrado realmente
            return $stmt->rowCount() > 0;

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla el borrado
            throw new RuntimeException(
                'Error al eliminar el producto (puede estar asociado a algún pedido): ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function orderProductos(int $criterio): PDOStatement
    {
        try {

            // Si el criterio está fuera de rango se ordena por id
            if ($criterio < 1 || $criterio > 7) {
                $criterio = 1;
            }

            // Misma consulta que obtenerProductos() pero con etiquetas en 5.ª posición,
            // para que el número de columna del ORDER BY coincida con el del menú Ordenar
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    (
                        SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                        FROM productos_etiquetas
                        INNER JOIN etiquetas
                            ON productos_etiquetas.etiqueta_id = etiquetas.id
                        WHERE productos_etiquetas.producto_id = productos.id
                    ) AS etiquetas,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY $criterio ASC
            ";

            // Fija FETCH_OBJ ANTES de query(): el PDOStatement hereda el modo al crearse
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $this->conexion->query($sql);

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new RuntimeException(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function filterProductos(string $expresion): PDOStatement
    {
        try {

            $sql = "
                SELECT * FROM (
                    SELECT
                        productos.id,
                        productos.nombre,
                        productos.descripcion,
                        categorias.nombre AS categoria,
                        (
                            SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                            FROM productos_etiquetas
                            INNER JOIN etiquetas
                                ON productos_etiquetas.etiqueta_id = etiquetas.id
                            WHERE productos_etiquetas.producto_id = productos.id
                        ) AS etiquetas,
                        productos.stock,
                        productos.precio
                    FROM productos
                    INNER JOIN categorias
                        ON productos.categoria_id = categorias.id
                ) AS listado
                WHERE CONCAT_WS(' ', id, nombre, descripcion, categoria, etiquetas, stock, precio) LIKE :expresion
                ORDER BY id ASC
            ";

            $stmt = $this->conexion->prepare($sql);

            // Los comodines % se añaden al valor vinculado, nunca dentro de la SQL
            $stmt->bindValue(':expresion', '%' . $expresion . '%', PDO::PARAM_STR);

            // Las filas se leerán como objetos stdClass, como en el resto de listados
            $stmt->setFetchMode(PDO::FETCH_OBJ);

            $stmt->execute();

            return $stmt;

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new RuntimeException(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}
