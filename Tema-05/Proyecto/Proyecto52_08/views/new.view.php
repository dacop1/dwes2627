<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Nuevo Producto - DWES Tema 5</title>
</head>

<body>
    <div class="container mt-3">

        <!-- Cabecera -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Formulario Nuevo Producto</legend>

                <!-- 
                    Formulario POST a create.php
                    Campos: nombre, descripcion, categoria_id, stock, precio
                    Todos required (validación HTML5 básica)
                -->
                <form action="create.php" method="post">
                    <!-- Nombre del producto -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>

                    <!-- Descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" required>
                    </div>

                    <!-- Categoría: select dinámico desde $categorias (array asociativo) -->
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría:</label>
                        <select class="form-select" id="categoria_id" name="categoria_id" required>
                            <option value="" selected disabled>Seleccione Categoría ...</option>
                            <?php foreach ($categorias as $categoria) : ?>
                                <!-- value = id (PK), texto = nombre categoría -->
                                <option value="<?= $categoria['id'] ?>"><?= htmlspecialchars($categoria['categoria']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Stock: número entero >= 0 -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" min="0" step="1" class="form-control" id="stock" name="stock" required>
                    </div>

                    <!-- Precio: número decimal >= 0, 2 decimales -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" min="0" step="0.01" class="form-control" id="precio" name="precio" required>
                    </div>

                    <br>
                    <!-- Botones: Cancelar (vuelve a index), Borrar (reset form), Enviar -->
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="reset" class="btn-solid theme-warning">Borrar</button>
                        <button type="submit" class="btn-solid theme-primary">Crear Producto</button>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>