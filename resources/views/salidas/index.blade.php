
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Salidas (Ventas)</h2>
            <a href="{{ route('salidas.create') }}" class="btn btn-primary">Registrar Venta</a>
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
                                <th class="text-center text-nowrap">Factura</th>
                                <th class="text-nowrap">Fecha</th>
                                <th class="text-nowrap">Cliente</th>
                                <th class="text-end text-nowrap">Total</th>
                                <th class="text-center text-nowrap px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salidas as $sal)
                            <tr>
                                <td class="text-muted fw-medium px-4">#{{ $sal->id }}</td>
                                <td class="text-center">
                                    <span class="badge bg-warning text-dark px-3 py-1 shadow-sm border" style="font-size: 0.9rem;">{{ $sal->factura->numero_factura ?? 'N/A' }}</span>
                                </td>
                                <td class="fw-bold text-dark">{{ $sal->fecha }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.9rem;">{{ $sal->cliente->nombre ?? 'Público General' }}</span>
                                </td>
                                <td class="text-end fw-bold text-success">${{ number_format($sal->total, 2) }}</td>
                                <td class="text-center text-nowrap px-4">
                                    <a href="{{ route('salidas.show', $sal->id) }}" class="btn btn-sm btn-info text-white"><i class="bi bi-receipt"></i> Detalle / Factura</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted">Aún no hay ventas registradas en el sistema.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div></div></div></div>
</x-app-layout>
