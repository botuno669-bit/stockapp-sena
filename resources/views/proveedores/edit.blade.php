
<x-app-layout>
    <x-slot name="header"><h2>Editar Proveedor</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        <form method="POST" action="{{ route('proveedores.update', $proveedor->id) }}">
            @csrf @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6"><label>Nombre</label><input type="text" name="nombre" class="form-control" required value="{{ old('nombre', $proveedor->nombre) }}"></div>
                <div class="col-md-6"><label>NIT</label><input type="text" name="nit" class="form-control" required value="{{ old('nit', $proveedor->nit) }}"></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><label>Teléfono</label><input type="text" name="telefono" class="form-control" value="{{ old('telefono', $proveedor->telefono) }}"></div>
                <div class="col-md-4"><label>Ciudad</label><input type="text" name="ciudad" class="form-control" value="{{ old('ciudad', $proveedor->ciudad) }}"></div>
                <div class="col-md-4"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $proveedor->email) }}"></div>
            </div>
            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div></div></div></div>
</x-app-layout>
