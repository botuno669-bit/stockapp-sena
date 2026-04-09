<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reporte de Valorización de Inventario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Resumen Financiero -->
            <div class="row mb-5">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card card-hover-animate h-100 p-3" style="border-left: 4px solid var(--premium-primary) !important;">
                        <div class="card-body">
                            <h5 class="text-uppercase mb-2 text-muted" style="font-size: 0.8rem; letter-spacing: 1px;">Capital Invertido (Compra)</h5>
                            <h3 class="fs-3 fw-bold mb-0 text-dark">${{ number_format($totalCapitalCompra, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card card-hover-animate h-100 p-3" style="border-left: 4px solid var(--premium-success) !important;">
                        <div class="card-body">
                            <h5 class="text-uppercase mb-2 text-muted" style="font-size: 0.8rem; letter-spacing: 1px;">Valor Potencial (Venta)</h5>
                            <h3 class="fs-3 fw-bold mb-0 text-dark">${{ number_format($totalCapitalVenta, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card card-hover-animate h-100 p-3" style="border-left: 4px solid var(--premium-warning) !important;">
                        <div class="card-body">
                            <h5 class="text-uppercase mb-2 text-muted" style="font-size: 0.8rem; letter-spacing: 1px;">Ganancia Bruta Esperada</h5>
                            <h3 class="fs-3 fw-bold mb-0 text-dark">${{ number_format($potencialGanancia, 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de Inventario -->
            <div class="card">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table align-middle" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-nowrap">Referencia</th>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th class="text-center text-nowrap">Stock Actual</th>
                                    <th class="text-center text-nowrap">Valor Costo Unit.</th>
                                    <th class="text-center text-nowrap">Costo Total</th>
                                    <th class="text-center text-nowrap">Valor Venta Unit.</th>
                                    <th class="text-center text-nowrap">Potencial Venta Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productos as $prod)
                                    <tr>
                                        <td class="text-muted">{{ $prod->referencia }}</td>
                                        <td class="fw-medium text-dark" style="min-width: 150px;">{{ $prod->nombre }}</td>
                                        <td>{{ $prod->subcategoria->categoria->nombre ?? '' }}</td>
                                        <td class="text-center fw-bold">{{ $prod->stock_actual }}</td>
                                        <td class="text-center text-muted">${{ number_format($prod->precio_compra, 2) }}</td>
                                        <td class="text-center fw-bold">${{ number_format($prod->stock_actual * $prod->precio_compra, 2) }}</td>
                                        <td class="text-center text-muted">${{ number_format($prod->precio_venta, 2) }}</td>
                                        <td class="text-center fw-bold text-success">${{ number_format($prod->stock_actual * $prod->precio_venta, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-group-divider fw-bold">
                                <tr>
                                    <td colspan="5" class="text-end pe-4">TOTALES GENERALES:</td>
                                    <td class="text-center">${{ number_format($totalCapitalCompra, 2) }}</td>
                                    <td></td>
                                    <td class="text-center text-success">${{ number_format($totalCapitalVenta, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
