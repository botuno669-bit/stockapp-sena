
<x-app-layout>
    <x-slot name="header"><h2>Editar Producto</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        <form method="POST" action="{{ route('productos.update', $producto->id) }}">
            @csrf @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Nombre</label><input type="text" name="nombre" class="form-control" required value="{{ old('nombre', $producto->nombre) }}">
                </div>
                <div class="col-md-6">
                    <label>Referencia</label><input type="text" name="referencia" class="form-control" required value="{{ old('referencia', $producto->referencia) }}">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Subcategoría</label>
                    <select name="subcategoria_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        @foreach($subcategorias as $sub)
                            <option value="{{ $sub->id }}" {{ (old('subcategoria_id') ?? $producto->subcategoria_id) == $sub->id ? 'selected' : '' }}>{{ $sub->categoria->nombre }} - {{ $sub->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Stock Mínimo</label><input type="number" name="stock_minimo" class="form-control" required min="0" value="{{ old('stock_minimo', $producto->stock_minimo) }}">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Precio Compra</label><input type="number" step="0.01" name="precio_compra" class="form-control" required min="0" value="{{ old('precio_compra', $producto->precio_compra) }}">
                </div>
                <div class="col-md-6">
                    <label>Precio Venta</label><input type="number" step="0.01" name="precio_venta" class="form-control" required min="0" value="{{ old('precio_venta', $producto->precio_venta) }}">
                </div>
            </div>
            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div></div></div></div>
</x-app-layout>
