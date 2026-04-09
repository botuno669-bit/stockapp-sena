<div id="sidebar">
    <div class="sidebar-heading text-center">
        <i class="bi bi-box-seam me-2"></i> StockApp SENA
    </div>
    
    <div class="list-group list-group-flush mt-3">
        <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        
        <h6 class="text-uppercase px-4 mt-4 mb-2" style="font-size:0.75rem; font-weight:700; letter-spacing:1px; color:#818cf8;">Catálogo</h6>
        
        <a href="{{ route('categorias.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Categorías
        </a>
        <a href="{{ route('subcategorias.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('subcategorias.*') ? 'active' : '' }}">
            <i class="bi bi-bookmark"></i> Subcategorías
        </a>
        <a href="{{ route('productos.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('productos.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Productos
        </a>
        
        <h6 class="text-uppercase px-4 mt-4 mb-2" style="font-size:0.75rem; font-weight:700; letter-spacing:1px; color:#818cf8;">Gestión</h6>
        
        <a href="{{ route('proveedores.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Proveedores
        </a>
        <a href="{{ route('clientes.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Clientes
        </a>

        <h6 class="text-uppercase px-4 mt-4 mb-2" style="font-size:0.75rem; font-weight:700; letter-spacing:1px; color:#818cf8;">Operaciones</h6>

        <a href="{{ route('entradas.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('entradas.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-down-left-square"></i> Entradas
        </a>
        <a href="{{ route('salidas.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('salidas.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-up-right-square"></i> Salidas
        </a>

        <h6 class="text-uppercase px-4 mt-4 mb-2" style="font-size:0.75rem; font-weight:700; letter-spacing:1px; color:#818cf8;">Administración</h6>

        <a href="{{ route('movimientos.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('movimientos.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> Auditoría
        </a>
        <a href="{{ route('reportes.inventario') }}" class="list-group-item list-group-item-action {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> Reportes
        </a>
    </div>
</div>
