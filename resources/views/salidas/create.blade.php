
<x-app-layout>
    <x-slot name="header"><h2>Registrar Salida (Venta)</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        @if($errors->any())
            <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('salidas.store') }}">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Cliente</label>
                    <select name="cliente_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        @foreach($clientes as $cli)
                            <option value="{{ $cli->id }}">{{ $cli->nombre }} ({{ $cli->documento }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Fecha</label><input type="date" name="fecha" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
            </div>
            <div class="mb-3">
                <label>Observaciones</label><textarea name="observaciones" class="form-control"></textarea>
            </div>
            <!-- Tabla Productos -->
            <hr><h4>Productos a Vender</h4>
            <table class="table table-bordered mt-3" id="tabla-productos">
                <thead><tr><th>Producto (Máximo disponible)</th><th>Cantidad</th><th>Precio Venta</th><th></th></tr></thead>
                <tbody id="filas-productos"></tbody>
            </table>
            <button type="button" class="btn btn-outline-success btn-sm mb-3" onclick="agregarFila()">+ Agregar Fila</button>
            <br>
            <button class="btn btn-primary">Registrar Salida</button>
            <a href="{{ route('salidas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div></div></div></div>

    <script>
        const productos = @json($productos);
        let contador = 0;
        function agregarFila() {
            const i = contador++;
            const opciones = productos.map(p => `<option value='${p.id}'>${p.nombre} (${p.referencia}) - Max: ${p.stock_actual}</option>`).join('');
            const fila = `
                <tr id='fila-${i}'>
                    <td>
                        <select name='productos[${i}][id]' class='form-control select-prod' onchange='actualizarPrecio(this, ${i})' required>
                            <option value=''>Seleccione...</option>
                            ${opciones}
                        </select>
                    </td>
                    <td><input type='number' name='productos[${i}][cantidad]' class='form-control' min='1' value='1' required></td>
                    <td><input type='number' step='0.01' name='productos[${i}][precio]' id='precio-${i}' class='form-control' required></td>
                    <td><button type='button' class='btn btn-danger btn-sm' onclick='document.getElementById("fila-${i}").remove()'>✕</button></td>
                </tr>
            `;
            document.getElementById('filas-productos').insertAdjacentHTML('beforeend', fila);
        }
        function actualizarPrecio(selectElem, idx) {
            const prodId = parseInt(selectElem.value);
            const prod = productos.find(p => p.id === prodId);
            if(prod) {
                document.getElementById('precio-'+idx).value = prod.precio_venta;
            }
        }
        window.onload = function() { agregarFila(); }
    </script>
</x-app-layout>
