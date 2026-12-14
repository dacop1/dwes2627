<!-- ===== PARTIAL NOTIFY: Muestra mensaje de notificación/éxito si existe $notify ===== -->
<!-- Incluido en index.view.php tras error.partial.php -->
<!-- Bootstrap Alert: warning (amarillo), dismissible, fade/show -->

<?php if (isset($notify)): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>MENSAJE: </strong> <?= htmlspecialchars($notify); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>