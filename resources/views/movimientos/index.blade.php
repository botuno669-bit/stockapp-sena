
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Auditoría de Movimientos</h2>
    </x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        
        <form method="GET" action="{{ route('movimientos.index') }}" class="row g-3 mb-4 align-items-end">
            <div class="col-md-2">
                <label>Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="">Todos</option>
                    <option value="entrada" {{ request('tipo')=='entrada'?'selected':'' }}>Entrada</option>
                    <option value="salida" {{ request('tipo')=='salida'?'selected':'' }}>Salida</option>
                </select>
            </div>
            <div class="col-md-4">
                <label>Producto</label>
                <select name="producto_id" class="form-select">
                    <option value="">Todos</option>
                    @foreach($productos as $p)
                        <option value="{{ $p->id }}" {{ request('producto_id')==$p->id?'selected':'' }}>{{ $p->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>Desde</label>
                <input type="date" name="desde" value="{{ request('desde') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label>Hasta</label>
                <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle" style="font-size: 0.85rem;">
                <thead class="table-dark"><tr>
                    <th class="text-nowrap">Fecha/Hora</th><th>Tipo</th><th>Producto</th>
                    <th>Cant</th><th>Antes</th><th>Después</th>
                    <th>Ref</th><th>Usuario</th>
                </tr></thead>
                <tbody>
                @forelse($movimientos as $mov)
                    <tr class="{{ $mov->tipo == 'entrada' ? 'table-success' : 'table-danger' }}">
                        <td class="text-nowrap text-muted">{{ $mov->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            @if($mov->tipo == 'entrada')
                                <span class="badge" style="background:#d1fae5; color:#047857;">ENTRADA</span>
                            @else
                                <span class="badge" style="background:#fee2e2; color:#b91c1c;">SALIDA</span>
                            @endif
                        </td>
                        <td class="fw-medium text-dark" style="min-width: 180px;">{{ $mov->producto->nombre }}</td>
                        <td><b class="{{ $mov->tipo==='entrada'?'text-success':'text-danger' }}">{{ $mov->tipo==='entrada'?'+':'-' }}{{ $mov->cantidad }}</b></td>
                        <td class="text-muted">{{ $mov->stock_antes }}</td>
                        <td><strong class="text-dark">{{ $mov->stock_despues }}</strong></td>
                        <td>{{ ucfirst($mov->referencia_tipo) }} <a href="{{ url($mov->referencia_tipo.'s/'.$mov->referencia_id) }}" class="text-decoration-none">#{{ $mov->referencia_id }}</a></td>
                        <td class="text-muted">{{ $mov->user->name ?? 'Sistema' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4">No se encontraron movimientos.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $movimientos->withQueryString()->links() }}
        </div>

    </div></div></div></div>
</x-app-layout>
