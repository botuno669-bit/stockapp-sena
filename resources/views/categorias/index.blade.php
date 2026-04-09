
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categorías</h2>
            <a href="{{ route('categorias.create') }}" class="btn btn-primary">Registrar Categoría</a>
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
                                <th class="text-nowrap px-4">ID</th>
                                <th class="text-nowrap">Nombre</th>
                                <th class="text-nowrap">Descripción</th>
                                <th class="text-center text-nowrap">Subcategorías</th>
                                <th class="text-center text-nowrap px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $cat)
                            <tr>
                                <td class="text-muted fw-medium px-4">#{{ $cat->id }}</td>
                                <td class="fw-bold text-dark">{{ $cat->nombre }}</td>
                                <td class="text-muted">{{ Str::limit($cat->descripcion, 60) }}</td>
                                <td class="text-center">
                                    <span class="badge bg-secondary px-3 py-2 shadow-sm" style="font-size: 0.9rem;">{{ $cat->subcategorias_count ?? 0 }}</span>
                                </td>
                                <td class="text-center text-nowrap px-4">
                                    <a href="{{ route('categorias.edit', $cat->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('categorias.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-5 text-muted">Aún no hay categorías en el sistema.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div></div></div></div>
</x-app-layout>
