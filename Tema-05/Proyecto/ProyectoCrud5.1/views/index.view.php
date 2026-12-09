<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Tabla de Productos - clase mysqli</title>
</head>

<body>
    <div class="container mt-3">

        <!-- cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <!-- mensajes de error, solo si existe mensaje error -->
        <?php require_once __DIR__ . '/partials/error.partial.php'; ?>

        <!-- mensajes de notificación, solo si existe -->
        <?php require_once __DIR__ . '/partials/notify.partial.php'; ?>

        <!-- menú principal de la aplicación -->
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Tabla de Productos</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Categoria</th>
                            <th scope="col" class="text-end">Stock</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- $productos es un objeto de la clase mysqli_result -->
                        <!-- Extraigo fila a fila mediante un objeto de la clase producto con el método fetch_object() de la clase mysqli_result -->
                        <?php while ($producto = $productos->fetch_object()): ?>
                            <tr>
                                <th scope="row" class="text-end"><?= $producto->id ?></th>
                                <td><?= htmlspecialchars($producto->nombre) ?></td>
                                <td><?= htmlspecialchars($producto->descripcion) ?></td>
                                <td><?= htmlspecialchars($producto->categoria) ?></td>
                                <td class="text-end"><?= $producto->stock ?></td>
                                <td class="text-end"><?= number_format($producto->precio, 2, ',', '.') ?> €</td>
                                <td>
                                    <!-- grupo botones -->
                                    <div class="btn-group" role="group" aria-label="Acciones Producto">
                                    <!-- editar -->
                                    <a href="edit.php?id=<?= $producto->id ?>" class="btn-outline theme-primary" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                    <!-- eliminar -->
                                    <a href="delete.php?id=<?= $producto->id ?>" class="btn-outline theme-danger" title="Eliminar" onclick="return confirm('¿Confirmar eliminación del producto?')"><i class="bi bi-trash"></i></a>
                                    <!-- ver -->
                                    <a href="show.php?id=<?= $producto->id ?>" class="btn-outline theme-warning" title="Mostrar"><i class="bi bi-eye"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <td colspan="6"><?= $productos->num_rows ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>

        <!-- pie de página de la aplicación -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>

        <!-- js bootstrap básico 6.0 -->
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>
