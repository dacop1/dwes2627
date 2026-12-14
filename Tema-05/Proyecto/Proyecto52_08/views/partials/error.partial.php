<!-- ===== PARTIAL ERROR: Muestra mensaje de error si existe variable $error ===== -->
<!-- Incluido en index.view.php (y otras) tras header -->
<!-- Bootstrap Alert: danger (rojo), dismissible (cerrable), fade/show (animación) -->

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>ERROR: </strong> <?= htmlspecialchars($error); ?>
        <!-- Botón cerrar (requiere JS Bootstrap) -->
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>