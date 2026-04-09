
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h3 mb-0" style="font-weight: 700;">Panel de Control</h2>
                    <p class="text-muted">Desempeño general de StockApp SENA</p>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card card-hover-animate h-100 p-3">
                        <div class="card-body">
                            <div class="stat-icon-wrapper stat-icon-primary">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <h6 class="text-muted text-uppercase mb-1" style="font-size:0.8rem; letter-spacing:1px;">Productos</h4>
                            <h2 class="fs-2 fw-bold mb-0 text-dark">{{ \App\Models\Producto::count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card card-hover-animate h-100 p-3">
                        <div class="card-body">
                            <div class="stat-icon-wrapper stat-icon-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                            <h6 class="text-muted text-uppercase mb-1" style="font-size:0.8rem; letter-spacing:1px;">Stock Crítico</h4>
                            <h2 class="fs-2 fw-bold mb-0 text-dark">{{ \App\Models\Producto::stockCritico()->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card card-hover-animate h-100 p-3">
                        <div class="card-body">
                            <div class="stat-icon-wrapper stat-icon-success">
                                <i class="bi bi-arrow-down-left-square"></i>
                            </div>
                            <h6 class="text-muted text-uppercase mb-1" style="font-size:0.8rem; letter-spacing:1px;">Entradas</h4>
                            <h2 class="fs-2 fw-bold mb-0 text-dark">{{ \App\Models\Entrada::count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card card-hover-animate h-100 p-3">
                        <div class="card-body">
                            <div class="stat-icon-wrapper stat-icon-danger">
                                <i class="bi bi-arrow-up-right-square"></i>
                            </div>
                            <h6 class="text-muted text-uppercase mb-1" style="font-size:0.8rem; letter-spacing:1px;">Salidas</h4>
                            <h2 class="fs-2 fw-bold mb-0 text-dark">{{ \App\Models\Salida::count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Latest Activity -->
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4">Última Actividad</h5>
                    <div class="table-responsive">
                        <table class="table align-middle" style="font-size: 0.85rem;">
                            <thead>
                                <tr>
                                    <th class="text-nowrap">Fecha</th>
                                    <th>Tipo</th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Usuario</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Movimiento::with(['producto','user'])->latest()->take(5)->get() as $mov)
                                <tr>
                                    <td class="text-muted text-nowrap">{{ $mov->created_at->format('Y-m-d H:i') }}</td>
                                    <td>
                                        @if($mov->tipo == 'entrada')
                                            <span class="badge" style="background:#d1fae5; color:#047857;">ENTRADA</span>
                                        @else
                                            <span class="badge" style="background:#fee2e2; color:#b91c1c;">SALIDA</span>
                                        @endif
                                    </td>
                                    <td class="fw-medium text-dark" style="min-width: 180px;">{{ $mov->producto->nombre }}</td>
                                    <td><strong class="{{ $mov->tipo==='entrada'?'text-success':'text-danger' }}">{{ $mov->tipo==='entrada'?'+':'-' }}{{ $mov->cantidad }}</strong></td>
                                    <td class="text-muted">{{ $mov->user->name ?? 'Sistema' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
