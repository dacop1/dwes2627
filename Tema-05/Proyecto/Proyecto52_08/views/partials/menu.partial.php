<!-- ===== PARTIAL MENU: Navegación principal (Responsive con Drawer Bootstrap 6) ===== -->
<!-- Incluido en index.view.php, new.view.php, edit.view.php, show.view.php -->

<nav class="navbar md:navbar-expand bg-1">
    <div class="container-fluid">
        <!-- Brand/Logo -->
        <a class="navbar-brand" href="index.php">Productos</a>

        <!-- Botón hamburguesa para móvil (drawer offcanvas) -->
        <button class="btn-icon navbar-toggler" type="button" 
                data-bs-toggle="drawer" data-bs-target="#navbarDrawer" 
                aria-controls="navbarDrawer" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <!-- Drawer (panel lateral derecho en móvil, integrado en navbar en desktop) -->
        <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarDrawerLabel">Menú</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
            </div>
            <div class="drawer-body mb-2 md:mb-0">
                <!-- Enlaces de navegación principal -->
                <ul class="nav navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Listado</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="new.php">Nuevo</a>
                    </li>

                    <!-- Submenú "Ordenar" (menu-toggle + menu dropdown) -->
                    <li class="nav-item">
                        <button class="nav-link menu-toggle" type="button" data-bs-toggle="menu" aria-expanded="false">
                            Ordenar
                        </button>
                        <div class="menu">
                            <!-- Cada criterio llama a order.php?criterio=N -->
                            <a class="menu-item" href="order.php?criterio=1">Id</a>
                            <a class="menu-item" href="order.php?criterio=2">Nombre</a>
                            <a class="menu-item" href="order.php?criterio=3">Descripción</a>
                            <a class="menu-item" href="order.php?criterio=4">Categoría</a>
                            <a class="menu-item" href="order.php?criterio=5">Stock</a>
                            <a class="menu-item" href="order.php?criterio=6">Precio</a>
                        </div>
                    </li>
                </ul>

                <!-- Formulario de búsqueda (GET a filter.php) -->
                <form class="d-flex" role="search" action="filter.php" method="get">
                    <input class="form-control me-2" type="search" name="expresion" placeholder="Buscar" aria-label="Buscar">
                    <button class="btn-outline theme-primary" type="submit">Buscar</button>
                </form>
            </div>
        </dialog>
    </div>
</nav>