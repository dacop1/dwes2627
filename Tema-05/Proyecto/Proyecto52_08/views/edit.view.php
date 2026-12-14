<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Editar Producto - DWES Tema 5</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Formulario Edición de Producto</legend>

                <!-- 
                    Formulario POST a update.php?id=X (ID en query string)
                    Recibe $producto (objeto con datos actuales) y $categorias (array para select)
                    NOTA: Los inputs stock y precio NO tienen value="<?= ... ?>" -> bug: no muestran valor actual
                -->
                <form action="update.php?id=<?= $id ?>" method="post">
                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($producto->nombre) ?>" required>
                    </div>

                    <!-- Descripción: BUG - type="date" debería ser type="text" -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?= htmlspecialchars($producto->descripcion) ?>" required>
                    </div>

                    <!-- Categoría: Combobox personalizado (Bootstrap 6) -->
                    <!-- Genera dinámicamente opciones desde $categorias -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <button class="form-control combobox-toggle" type="button"
                            data-bs-toggle="combobox"
                            data-bs-name="categoria_id"  <!-- IMPORTANTE: name debe coincidir con BD -->
                            data-bs-placeholder="Seleccione Categoría …">
                            <span class="combobox-value">Seleccione Categoría ...</span>
                            <svg class="combobox-caret" width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.46967 5.46967C0.762563 5.17678 1.23744 5.17678 1.53033 5.46967L5 8.93934L8.46967 5.46967C8.76256 5.17678 9.23744 5.17678 9.53033 5.46967C9.82322 5.76256 9.82322 6.23744 9.53033 6.53033L5.53033 10.5303C5.23744 10.8232 4.76256 10.8232 4.46967 10.5303L0.46967 6.53033C0.176777 6.23744 0.176777 5.76256 0.46967 5.46967Z" fill="currentcolor" />
                            </svg>
                        </button>
                        <div class="menu">
                            <?php foreach ($categorias as $categoria) : ?>
                                <!-- selected si coincide con categoría actual del producto -->
                                <button class="menu-item <?= ($producto->categoria_id == $categoria['id']) ? 'selected' : '' ?>" 
                                        type="button" data-bs-value="<?= $categoria['id'] ?>">
                                    <?= htmlspecialchars($categoria['categoria']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <!-- Input hidden para enviar el valor seleccionado (combobox no envía por defecto) -->
                        <input type="hidden" name="categoria_id" id="categoria_id">
                    </div>

                    <!-- Stock: BUG - falta value="<?= $producto->stock ?>" -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" min="0" step="1" class="form-control" id="stock" name="stock" value="<?= $producto->stock ?>" required>
                    </div>     

                    <!-- Precio: BUG - falta value="<?= $producto->precio ?>" -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" min="0" step="0.01" class="form-control" id="precio" name="precio" value="<?= $producto->precio ?>" required>
                    </div>

                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="submit" class="btn-solid theme-primary">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
