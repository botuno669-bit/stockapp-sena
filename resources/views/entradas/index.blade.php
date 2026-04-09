
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Entradas (Compras)</h2>
            <a href="{{ route('entradas.create') }}" class="btn btn-primary">Registrar Compra</a>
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
                                <th class="text-nowrap px-4">#</th>
                                <th class="text-nowrap">Fecha</th>
                                <th class="text-nowrap">Proveedor</th>
                                <th class="text-end text-nowrap">Total</th>
                                <th class="text-center text-nowrap">Usuario</th>
                                <th class="text-center text-nowrap px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entradas as $ent)
                            <tr>
                                <td class="text-muted fw-medium px-4">#{{ $ent->id }}</td>
                                <td class="fw-bold text-dark">{{ $ent->fecha }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.9rem;">{{ $ent->proveedor->nombre ?? 'N/A' }}</span>
                                </td>
                                <td class="text-end fw-bold text-success">${{ number_format($ent->total, 2) }}</td>
                                <td class="text-center">
                                    <span class="text-muted"><i class="bi bi-person-circle me-1"></i> {{ $ent->user->name ?? 'N/A' }}</span>
                                </td>
                                <td class="text-center text-nowrap px-4">
                                    <a href="{{ route('entradas.show', $ent->id) }}" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i> Detalle</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted">Aún no hay compras registradas en el sistema.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div></div></div></div>
</x-app-layout>
