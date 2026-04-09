
<x-app-layout>
    <x-slot name="header"><h2>Editar Cliente</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        <form method="POST" action="{{ route('clientes.update', $cliente->id) }}">
            @csrf @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6"><label>Nombre Compartido</label><input type="text" name="nombre" class="form-control" required value="{{ old('nombre', $cliente->nombre) }}"></div>
                <div class="col-md-3"><label>Documento</label><input type="text" name="documento" class="form-control" required value="{{ old('documento', $cliente->documento) }}"></div>
                <div class="col-md-3"><label>Tipo Doc</label>
                    <select name="tipo_documento" class="form-control">
                        <option value="CC" {{ $cliente->tipo_documento == 'CC' ? 'selected' : '' }}>CC</option>
                        <option value="NIT" {{ $cliente->tipo_documento == 'NIT' ? 'selected' : '' }}>NIT</option>
                        <option value="CE" {{ $cliente->tipo_documento == 'CE' ? 'selected' : '' }}>CE</option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><label>Teléfono</label><input type="text" name="telefono" class="form-control" value="{{ old('telefono', $cliente->telefono) }}"></div>
                <div class="col-md-4"><label>Ciudad</label><input type="text" name="ciudad" class="form-control" value="{{ old('ciudad', $cliente->ciudad) }}"></div>
                <div class="col-md-4"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $cliente->email) }}"></div>
            </div>
            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div></div></div></div>
</x-app-layout>
