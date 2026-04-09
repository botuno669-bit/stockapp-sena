
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clientes</h2>
            <a href="{{ route('clientes.create') }}" class="btn btn-primary">Registrar Cliente</a>
        </div>
    </x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-nowrap px-4">Documento</th>
                                <th class="text-nowrap">Nombre</th>
                                <th class="text-nowrap">Teléfono</th>
                                <th class="text-nowrap">Ciudad</th>
                                <th class="text-center text-nowrap">Compras</th>
                                <th class="text-center text-nowrap px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clientes as $cli)
                            <tr>
                                <td class="text-muted fw-medium px-4">{{ $cli->documento }} <span class="badge bg-light text-dark border">{{ $cli->tipo_documento }}</span></td>
                                <td class="fw-bold text-dark">{{ $cli->nombre }}</td>
                                <td>{{ $cli->telefono }}</td>
                                <td>{{ $cli->ciudad }}</td>
                                <td class="text-center">
                                    <span class="badge bg-secondary px-3 py-2 shadow-sm" style="font-size: 0.9rem;">{{ $cli->salidas_count ?? 0 }}</span>
                                </td>
                                <td class="text-center text-nowrap px-4">
                                    <a href="{{ route('clientes.edit', $cli->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted">Aún no hay clientes en el sistema.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div></div></div></div>
</x-app-layout>
