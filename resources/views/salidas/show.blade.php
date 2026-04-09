<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Factura {{ $salida->factura->numero_factura ?? '' }}</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('salidas.index') }}" class="btn btn-light border btn-back"><i class="bi bi-arrow-left"></i> Volver</a>
                <button class="btn btn-primary btn-print" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir Factura</button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Factura Container -->
            <div id="invoice-container" class="bg-white shadow-lg rounded-lg overflow-hidden p-5" style="border-top: 5px solid var(--premium-primary);">
                
                <!-- Encabezado de la Empresa -->
                <div class="row mb-5 pb-4 border-bottom">
                    <div class="col-md-7">
                        <h2 class="fw-bold text-primary mb-1">STOCKAPP SENA</h2>
                        <p class="text-muted mb-0">Gestión de Inventarios Profesional</p>
                        <p class="mb-0">NIT: 800.123.456-1</p>
                        <p class="mb-0">Calle 100 #15-30, Edificio Tech, Piso 5</p>
                        <p class="mb-0">Bogotá D.C., Colombia</p>
                        <p class="mb-0"><i class="bi bi-telephone"></i> +57 (601) 345-6789</p>
                    </div>
                    <div class="col-md-5 text-md-end">
                        <div class="bg-light p-3 rounded border">
                            <h4 class="fw-bold mb-1">FACTURA DE VENTA</h4>
                            <h5 class="text-primary fw-bold mb-0">{{ $salida->factura->numero_factura ?? 'N/A' }}</h5>
                            <hr class="my-2">
                            <p class="mb-0 small text-uppercase fw-bold text-muted">Fecha de Emisión</p>
                            <p class="mb-0">{{ \Carbon\Carbon::parse($salida->fecha)->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Datos de Cliente y Factura -->
                <div class="row mb-5">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <h6 class="text-uppercase fw-bold text-muted border-bottom pb-2 mb-3">Facturar a:</h6>
                        <h5 class="fw-bold mb-1">{{ $salida->cliente->nombre ?? 'Público General' }}</h5>
                        <p class="mb-1"><strong>Documento:</strong> {{ $salida->cliente->documento ?? 'N/A' }} ({{ $salida->cliente->tipo_documento ?? 'CC' }})</p>
                        <p class="mb-1"><strong>Teléfono:</strong> {{ $salida->cliente->telefono ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Ciudad:</strong> {{ $salida->cliente->ciudad ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-uppercase fw-bold text-muted border-bottom pb-2 mb-3">Detalles de Venta:</h6>
                        <p class="mb-1"><strong>Vendedor:</strong> {{ $salida->user->name ?? 'Sistema' }}</p>
                        <p class="mb-1"><strong>Método de Pago:</strong> Efectivo / Transferencia</p>
                        <p class="mb-1"><strong>Estado:</strong> <span class="badge bg-success bg-opacity-10 text-success border border-success">{{ $salida->factura->estado ?? 'Emitida' }}</span></p>
                    </div>
                </div>

                <!-- Tabla de Productos -->
                <div class="table-responsive mb-5">
                    <table class="table table-bordered align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Descripción del Producto</th>
                                <th class="text-center" style="width: 100px;">Cant.</th>
                                <th class="text-end" style="width: 150px;">V. Unitario</th>
                                <th class="text-end" style="width: 150px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach($salida->productos as $item)
                            <tr>
                                <td class="text-center text-muted">{{ $i++ }}</td>
                                <td>
                                    <div class="fw-bold">{{ $item->nombre }}</div>
                                    <div class="small text-muted">{{ $item->referencia }}</div>
                                </td>
                                <td class="text-center">{{ $item->pivot->cantidad }}</td>
                                <td class="text-end">${{ number_format($item->pivot->precio_unitario, 2) }}</td>
                                <td class="text-end fw-bold">${{ number_format($item->pivot->cantidad * $item->pivot->precio_unitario, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" rowspan="3" class="border-0 align-top pt-4">
                                    <h6 class="fw-bold text-muted mb-2 small text-uppercase">Observaciones:</h6>
                                    <p class="small text-muted mb-0">{{ $salida->observaciones ?? 'Sin observaciones adicionales.' }}</p>
                                </td>
                                <td class="text-end fw-bold bg-light">Subtotal</td>
                                <td class="text-end bg-light">${{ number_format($salida->total, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold bg-light">IVA (0%)</td>
                                <td class="text-end bg-light">$0.00</td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold bg-primary text-white" style="font-size: 1.1rem;">TOTAL</td>
                                <td class="text-end fw-bold bg-primary text-white" style="font-size: 1.1rem;">${{ number_format($salida->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Pie de Factura -->
                <div class="row mt-5 pt-5 text-center">
                    <div class="col-md-6">
                        <div class="mx-auto" style="width: 200px; border-top: 1px solid #dee2e6;">
                            <p class="small text-muted mt-2">Firma Autorizada</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mx-auto" style="width: 200px; border-top: 1px solid #dee2e6;">
                            <p class="small text-muted mt-2">Aceptado Cliente</p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5 text-muted small border-top pt-4">
                    <p class="mb-1">Esta factura es un documento oficial de inventario emitido por StockApp SENA.</p>
                    <p class="mb-0"><em>Gracias por confiar en nuestros servicios.</em></p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
