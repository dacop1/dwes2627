<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Detalles del Producto - DWES Tema 5</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalles del Producto</legend>

                <!-- 
                    Vista de solo lectura (inputs disabled)
                    Recibe $producto (objeto con datos) y $categorias (array para buscar nombre categoría)
                    El formulario no envía datos (solo botón Volver)
                -->
                <form>
                    <!-- ID (solo lectura) -->
                    <div class="mb-3">
                        <label for="id" class="form-label">Id:</label>
                        <input type="text" class="form-control" id="id" value="<?= $producto->id ?>" disabled>
                    </div>

                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" value="<?= htmlspecialchars($producto->nombre) ?>" disabled>
                    </div>

                    <!-- Descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" value="<?= htmlspecialchars($producto->descripcion) ?>" disabled>
                    </div>

                    <!-- Categoría: buscar nombre en array $categorias usando categoria_id -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <?php
                        $nombreCategoria = '';
                        foreach ($categorias as $categoria) {
                            if ($categoria['id'] == $producto->categoria_id) {
                                $nombreCategoria = $categoria['categoria'];
                                break;
                            }
                        }
                        ?>
                        <input type="text" class="form-control" id="categoria" value="<?= htmlspecialchars($nombreCategoria) ?>" disabled>
                    </div>

                    <!-- Stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" value="<?= $producto->stock ?>" disabled>
                    </div>

                    <!-- Precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" class="form-control" id="precio" value="<?= $producto->precio ?>" disabled>
                    </div>

                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>