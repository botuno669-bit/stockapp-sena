
<x-app-layout>
    <x-slot name="header"><h2>Editar Categoría</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        <form method="POST" action="{{ route('categorias.update', $categoria->id) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" required value="{{ old('nombre', $categoria->nombre) }}">
            </div>
            <div class="mb-3">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control">{{ old('descripcion', $categoria->descripcion) }}</textarea>
            </div>
            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div></div></div></div>
</x-app-layout>
