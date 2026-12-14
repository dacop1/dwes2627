<!doctype html>
<html lang="es">

<head>
    <!-- Meta tags, CSS Bootstrap 6, Iconos Bootstrap -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Listado de Productos - DWES Tema 5</title>
</head>

<body>
    <div class="container mt-3">
        <!-- ===== CABECERA ===== -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <!-- ===== MENSAJES FLASH (error/notificación) ===== -->
        <!-- Se muestran solo si existen las variables $error / $notify -->
        <?php require_once __DIR__ . '/partials/error.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/notify.partial.php'; ?>

        <!-- ===== MENÚ NAVEGACIÓN ===== -->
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
                            <th scope="col">Categoría</th>
                            <th scope="col" class="text-end">Stock</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- 
                            $productos es un objeto mysqli_result (devuelto por el modelo).
                            fetch_object() itera fila a fila y mapea cada columna
                            a propiedades de un objeto stdClass (o Producto si se especifica).
                            Como el SELECT usa alias 'categoria', tendremos $producto->categoria
                        -->
                        <?php while ($producto = $productos->fetch_object()): ?>
                            <tr>
                                <th scope="row" class="text-end"><?= $producto->id ?></th>
                                <td><?= htmlspecialchars($producto->nombre) ?></td>
                                <td><?= htmlspecialchars($producto->descripcion) ?></td>
                                <td><?= htmlspecialchars($producto->categoria) ?></td>
                                <td class="text-end"><?= $producto->stock ?></td>
                                <!-- Formatear precio: 2 decimales, separador decimal coma, separador miles punto -->
                                <td class="text-end"><?= number_format($producto->precio, 2, ',', '.') ?> €</td>
                                <td>
                                    <!-- Grupo de botones de acción (Bootstrap) -->
                                    <div class="btn-group" role="group" aria-label="Acciones Producto">
                                        <!-- Editar: navega a edit.php?id=X -->
                                        <a href="edit.php?id=<?= $producto->id ?>" class="btn-outline theme-primary" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                        <!-- Eliminar: navega a delete.php?id=X con confirmación JS -->
                                        <a href="delete.php?id=<?= $producto->id ?>" class="btn-outline theme-danger" title="Eliminar" onclick="return confirm('¿Confirmar eliminación del producto?')"><i class="bi bi-trash"></i></a>
                                        <!-- Ver detalles: navega a show.php?id=X -->
                                        <a href="show.php?id=<?= $producto->id ?>" class="btn-outline theme-warning" title="Mostrar"><i class="bi bi-eye"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <!-- num_rows devuelve el número de filas en el result set -->
                            <td colspan="6"><?= $productos->num_rows ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>

        <!-- ===== FOOTER ===== -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <!-- ===== JS BOOTSTRAP (módulo ES6) ===== -->
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>