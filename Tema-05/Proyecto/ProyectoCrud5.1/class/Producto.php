<?php

/*
    Clase: Producto
    Descripción: Representa un producto de la tabla productos
    Caracteristicas: POO sin encapsulamiento.
*/

class Producto
{
    // Propiedades públicas, con los mismos nombres que las columnas de productos
    public ?int $id = null;
    public ?string $nombre = null;
    public ?string $descripcion = null;
    public ?float $precio = null;
    public ?int $stock = null;
    public ?int $categoria_id = null;

    // Método constructor sin encapsulamiento
    // Con ?? no se pisan los valores que fetch_object('Producto') asigna antes de llamar al constructor
    public function __construct(
        ?int $id = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?float $precio = null,
        ?int $stock = null,
        ?int $categoria_id = null
    ) {
        $this->id = $id ?? $this->id;
        $this->nombre = $nombre ?? $this->nombre;
        $this->descripcion = $descripcion ?? $this->descripcion;
        $this->precio = $precio ?? $this->precio;
        $this->stock = $stock ?? $this->stock;
        $this->categoria_id = $categoria_id ?? $this->categoria_id;
    }
}
