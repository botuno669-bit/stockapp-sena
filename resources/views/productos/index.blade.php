
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Productos</h2>
            <a href="{{ route('productos.create') }}" class="btn btn-primary">Registrar Producto</a>
        </div>
    </x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-nowrap px-4">Referencia</th>
                                <th class="text-nowrap">Nombre</th>
                                <th class="text-nowrap">Categoría / Subcategoría</th>
                                <th class="text-center text-nowrap">Stock</th>
                                <th class="text-end text-nowrap">P. Venta</th>
                                <th class="text-center text-nowrap">Estado</th>
                                <th class="text-center text-nowrap px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productos as $prod)
                            <tr>
                                <td class="text-muted fw-medium px-4">{{ $prod->referencia }}</td>
                                <td class="fw-bold text-dark" style="min-width: 180px;">{{ $prod->nombre }}</td>
                                <td>
                                    @if($prod->subcategoria)
                                        <span class="badge bg-light text-dark border px-2 py-1 shadow-sm" style="font-size: 0.75rem;">{{ $prod->subcategoria->categoria->nombre ?? '' }}</span>
                                        <i class="bi bi-chevron-right text-muted mx-0" style="font-size: 0.7rem;"></i>
                                        <span class="badge bg-secondary px-2 py-1 shadow-sm" style="font-size: 0.75rem;">{{ $prod->subcategoria->nombre }}</span>
                                    @else
                                        <span class="text-muted fst-italic" style="font-size: 0.85rem;">Sin asignar</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($prod->stock_actual <= $prod->stock_minimo)
                                        <span class="badge px-3 py-1 border shadow-sm" style="background:#fee2e2; color:#b91c1c; font-size: 0.85rem;">{{ $prod->stock_actual }} (Crítico)</span>
                                    @else
                                        <span class="badge px-3 py-1 border shadow-sm" style="background:#d1fae5; color:#047857; font-size: 0.85rem;">{{ $prod->stock_actual }}</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-dark">${{ number_format($prod->precio_venta, 2) }}</td>
                                <td class="text-center">
                                    @if($prod->estado)
                                        <span class="badge bg-primary bg-opacity-75 rounded-pill px-3">Activo</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill px-3">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap px-4">
                                    <a href="{{ route('productos.edit', $prod->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('productos.destroy', $prod->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Confirma la eliminación del producto?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center py-5 text-muted">Aún no hay productos en el inventario.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div></div></div></div>
</x-app-layout>
