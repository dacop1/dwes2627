<?php

/**
 * Clase Producto - Entidad de dominio (Modelo de datos)
 * 
 * Representa un producto en la aplicación. Es una clase simple (DTO/Entity)
 * sin encapsulamiento: todos sus atributos son públicos para facilitar
 * el mapeo directo desde/hacia la base de datos.
 * 
 * Estructura de la tabla 'productos' en BD:
 * - id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
 * - nombre        VARCHAR(100)  NOT NULL
 * - descripcion   TEXT          NULL
 * - precio        DECIMAL(8,2)  NOT NULL CHECK (precio >= 0)
 * - stock         INT UNSIGNED  NOT NULL DEFAULT 0
 * - categoria_id  INT UNSIGNED  NOT NULL (FK a categorias.id)
 * 
 * @property int|null    $id           Identificador único (auto-incremental en BD)
 * @property string|null $nombre       Nombre del producto (obligatorio)
 * @property string|null $descripcion  Descripción detallada (opcional)
 * @property float|null  $precio       Precio en euros con 2 decimales (>= 0)
 * @property int|null    $stock        Unidades disponibles (>= 0)
 * @property int|null    $categoria_id ID de la categoría (FK obligatoria)
 */

class Producto {

    // --- Atributos públicos (mapeo directo a columnas de la tabla productos) ---
    public ?int $id;              // PK: Identificador único (null al crear nuevo)
    public ?string $nombre;       // Nombre del producto
    public ?string $descripcion;  // Descripción libre
    public ?float $precio;        // Precio decimal (ej: 59.90)
    public ?int $stock;           // Cantidad en stock
    public ?int $categoria_id;    // FK: ID de la categoría (relación con tabla categorias)

    /**
     * Constructor con parámetros opcionales.
     * 
     * Permite crear un objeto Producto vacío (para formularios nuevos)
     * o con valores específicos (para editar, mostrar, o crear con datos).
     * Todos los parámetros son opcionales y aceptan null.
     * 
     * @param int|null    $id           ID del producto (null = nuevo)
     * @param string|null $nombre       Nombre del producto
     * @param string|null $descripcion  Descripción del producto
     * @param float|null  $precio       Precio del producto
     * @param int|null    $stock        Stock disponible
     * @param int|null    $categoria_id ID de la categoría asociada
     */
    public function __construct(
        ?int $id = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?float $precio = null,
        ?int $stock = null,
        ?int $categoria_id = null
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->stock = $stock;
        $this->categoria_id = $categoria_id;
    }
}