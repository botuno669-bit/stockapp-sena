
<x-app-layout>
    <x-slot name="header"><h2>Registrar Entrada (Compra)</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        <form method="POST" action="{{ route('entradas.store') }}">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Proveedor</label>
                    <select name="proveedor_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        @foreach($proveedores as $prov)
                            <option value="{{ $prov->id }}">{{ $prov->nombre }} ({{ $prov->nit }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Fecha</label><input type="date" name="fecha" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
            </div>
            <div class="mb-3">
                <label>Observaciones</label>
                <textarea name="observaciones" class="form-control"></textarea>
            </div>
            <hr>
            <h4>Productos</h4>
            <table class="table table-bordered mt-3" id="tabla-productos">
                <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio Unitario</th><th></th></tr></thead>
                <tbody id="filas-productos"></tbody>
            </table>
            <button type="button" class="btn btn-outline-success btn-sm mb-3" onclick="agregarFila()">+ Agregar Fila</button>
            <br>
            <button class="btn btn-primary">Guardar Entrada</button>
            <a href="{{ route('entradas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div></div></div></div>

    <script>
        const productos = @json($productos);
        let contador = 0;
        function agregarFila() {
            const i = contador++;
            const opciones = productos.map(p => `<option value='${p.id}'>${p.nombre} (${p.referencia}) - Stock: ${p.stock_actual}</option>`).join('');
            const fila = `
                <tr id='fila-${i}'>
                    <td>
                        <select name='productos[${i}][id]' class='form-control' required>
                            <option value=''>Seleccione...</option>
                            ${opciones}
                        </select>
                    </td>
                    <td><input type='number' name='productos[${i}][cantidad]' class='form-control' min='1' value='1' required></td>
                    <td><input type='number' name='productos[${i}][precio]' class='form-control' step='0.01' min='0' required></td>
                    <td><button type='button' class='btn btn-danger btn-sm' onclick='document.getElementById("fila-${i}").remove()'>✕</button></td>
                </tr>
            `;
            document.getElementById('filas-productos').insertAdjacentHTML('beforeend', fila);
        }
        window.onload = function() { agregarFila(); }
    </script>
</x-app-layout>
