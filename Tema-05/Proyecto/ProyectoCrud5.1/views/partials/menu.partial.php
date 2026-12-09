<!-- Menú principal de la aplicación -->
<nav class="navbar md:navbar-expand bg-1">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Productos</a>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
        <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
            </div>
            <div class="drawer-body mb-2 md:mb-0">
                <ul class="nav navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Listado</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="new.php">Nuevo</a>
                    </li>
                </ul>
                
                <!-- Ordenar productos -->
                <details class="mb-3">
                    <summary class="btn-solid theme-secondary" style="list-style: none; cursor: pointer; display: inline-block;">
                        Ordenar productos <i class="bi bi-chevron-down"></i>
                    </summary>
                    <ul class="nav flex-column mt-2">
                        <li class="nav-item"><a class="nav-link" href="order.php?criterio=1">Id</a></li>
                        <li class="nav-item"><a class="nav-link" href="order.php?criterio=2">Nombre</a></li>
                        <li class="nav-item"><a class="nav-link" href="order.php?criterio=3">Descripción</a></li>
                        <li class="nav-item"><a class="nav-link" href="order.php?criterio=4">Categoría</a></li>
                        <li class="nav-item"><a class="nav-link" href="order.php?criterio=5">Stock</a></li>
                        <li class="nav-item"><a class="nav-link" href="order.php?criterio=6">Precio</a></li>
                    </ul>
                </details>

                <!-- Buscador de productos -->
                <form action="filter.php" method="GET" class="d-flex mb-3">
                    <input type="text" name="expresion" class="form-control me-2" placeholder="Buscar productos...">

                    <button type="submit" class="btn btn-primary">
                        Buscar
                    </button>
                </form>

                
            </div>
        </dialog>
    </div>
</nav>
