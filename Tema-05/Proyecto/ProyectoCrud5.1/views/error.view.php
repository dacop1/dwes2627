<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Error</title>
</head>

<body>
    <div class="container mt-3">

        <!-- cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <!-- menú principal de la aplicación -->
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Error</legend>

                <!-- detalles de la excepción capturada en el controlador -->
                <table class="table">
                    <tbody>
                        <tr>
                            <th scope="row">Mensaje</th>
                            <td><?= htmlspecialchars($e->getMessage()) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Código</th>
                            <td><?= $e->getCode() ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Fichero</th>
                            <td><?= htmlspecialchars($e->getFile()) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Línea</th>
                            <td><?= $e->getLine() ?></td>
                        </tr>
                    </tbody>
                </table>

                <div class="btn-group" role="group">
                    <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
                </div>
            </div>
        </main>

        <!-- pie de página de la aplicación -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>

        <!-- js bootstrap básico 6.0 -->
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>
