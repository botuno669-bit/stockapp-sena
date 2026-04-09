<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Subcategorías') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 d-flex justify-content-between">
                <a href="{{ route('subcategorias.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nueva Subcategoría</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Categoría Padre</th>
                                    <th>Descripción</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subcategorias as $sub)
                                <tr>
                                    <td class="text-muted">#{{ $sub->id }}</td>
                                    <td class="fw-bold text-dark">{{ $sub->nombre }}</td>
                                    <td><span class="badge bg-secondary">{{ $sub->categoria->nombre ?? 'N/A' }}</span></td>
                                    <td class="text-muted">{{ Str::limit($sub->descripcion, 50) }}</td>
                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('subcategorias.edit', $sub) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('subcategorias.destroy', $sub) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta subcategoría?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if($subcategorias->isEmpty())
                            <div class="text-center py-5 text-muted">No hay subcategorías registradas.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
