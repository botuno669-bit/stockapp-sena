<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Comprobante de Entrada #{{ $entrada->id }}</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('entradas.index') }}" class="btn btn-light border btn-back"><i class="bi bi-arrow-left"></i> Volver</a>
                <button class="btn btn-primary btn-print" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir Comprobante</button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Comprobante Container -->
            <div id="invoice-container" class="bg-white shadow-lg rounded-lg overflow-hidden p-5" style="border-top: 5px solid #64748b;">
                
                <!-- Encabezado -->
                <div class="row mb-5 pb-4 border-bottom">
                    <div class="col-md-7">
                        <h2 class="fw-bold text-dark mb-1">STOCKAPP SENA</h2>
                        <p class="text-muted mb-0">Comprobante Interno de Almacén</p>
                        <p class="mb-0"><strong>Departamento:</strong> Recibo y Despacho</p>
                        <p class="mb-0">Sede Principal - Bogotá D.C.</p>
                    </div>
                    <div class="col-md-5 text-md-end">
                        <div class="bg-light p-3 rounded border">
                            <h4 class="fw-bold mb-1">ACTA DE RECEPCIÓN</h4>
                            <h5 class="text-dark fw-bold mb-0">#{{ str_pad($entrada->id, 6, '0', STR_PAD_LEFT) }}</h5>
                            <hr class="my-2">
                            <p class="mb-0 small text-uppercase fw-bold text-muted">Fecha de Ingreso</p>
                            <p class="mb-0">{{ \Carbon\Carbon::parse($entrada->fecha)->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Datos de Proveedor y Origen -->
                <div class="row mb-5">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <h6 class="text-uppercase fw-bold text-muted border-bottom pb-2 mb-3">Proveedor / Origen:</h6>
                        <h5 class="fw-bold mb-1">{{ $entrada->proveedor->nombre ?? 'N/A' }}</h5>
                        <p class="mb-1"><strong>NIT:</strong> {{ $entrada->proveedor->nit ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Ciudad:</strong> {{ $entrada->proveedor->ciudad ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Teléfono:</strong> {{ $entrada->proveedor->telefono ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-uppercase fw-bold text-muted border-bottom pb-2 mb-3">Información de Registro:</h6>
                        <p class="mb-1"><strong>Recibido por:</strong> {{ $entrada->user->name ?? 'Sistema' }}</p>
                        <p class="mb-1"><strong>Tipo de Movimiento:</strong> Entrada por Compra</p>
                        <p class="mb-1"><strong>Estado en Sistema:</strong> <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary shadow-sm">Procesado</span></p>
                    </div>
                </div>

                <!-- Tabla de Productos Recibidos -->
                <div class="table-responsive mb-5">
                    <table class="table table-bordered align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Descripción del Articulo</th>
                                <th class="text-center" style="width: 100px;">Cant.</th>
                                <th class="text-end" style="width: 150px;">Costo Unit.</th>
                                <th class="text-end" style="width: 150px;">Costo Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach($entrada->productos as $item)
                            <tr>
                                <td class="text-center text-muted">{{ $i++ }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->nombre }}</div>
                                    <div class="small text-muted">REF: {{ $item->referencia }}</div>
                                </td>
                                <td class="text-center fw-bold">{{ $item->pivot->cantidad }}</td>
                                <td class="text-end text-muted">${{ number_format($item->pivot->precio_unitario, 2) }}</td>
                                <td class="text-end fw-bold">${{ number_format($item->pivot->cantidad * $item->pivot->precio_unitario, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" rowspan="2" class="border-0 align-top pt-4">
                                    <h6 class="fw-bold text-muted mb-2 small text-uppercase">Notas de Recepción:</h6>
                                    <p class="small text-muted mb-0">{{ $entrada->observaciones ?? 'No se registraron novedades en la recepción de la mercancía.' }}</p>
                                </td>
                                <td class="text-end fw-bold bg-light">Valorización Total</td>
                                <td class="text-end bg-light fw-bold" style="font-size: 1.1rem;">${{ number_format($entrada->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Sección de Firmas Administrativas -->
                <div class="row mt-5 pt-5 text-center">
                    <div class="col-md-6 mb-5 mb-md-0">
                        <div class="mx-auto" style="width: 250px; border-top: 1px solid #dee2e6;">
                            <p class="small text-dark fw-bold mt-2 mb-0">{{ $entrada->user->name ?? 'Encargado de Bodega' }}</p>
                            <p class="small text-muted">Firma Recibido (Almacén)</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mx-auto" style="width: 250px; border-top: 1px solid #dee2e6;">
                            <p class="small text-dark fw-bold mt-2 mb-0">Entregado por:</p>
                            <p class="small text-muted">Firma Proveedor / Transportador</p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5 text-muted small border-top pt-4">
                    <p class="mb-1">Este documento es un registro interno para el control de inventarios de StockApp SENA.</p>
                    <p class="mb-0"><strong>PROHIBIDA SU VENTA A TERCEROS</strong></p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
