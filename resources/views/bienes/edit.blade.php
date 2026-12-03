@extends('layouts.base')
@section('subtitulo', 'Editar bien')
@section('boton-crear')
    <a href="{{ route('bienes.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap shrink-0 bg-red-700 text-white px-4 py-2 rounded hover:bg-red-500">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Regresar</span>
    </a>
@endsection

@section('contenido')
    <form action="{{ route('bienes.update', $bien->id) }}" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Código Patrimonial *</label>
            <input type="text" name="codigo" value="{{ old('codigo', $bien->codigo) }}"
                class="border rounded px-2 py-1 focus:outline-none @error('codigo') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('codigo')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Nombre del Bien *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $bien->nombre) }}"
                class="border rounded px-2 py-1 focus:outline-none @error('nombre') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('nombre')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Marca *</label>
            <select name="marca_id" class="border rounded px-2 py-1.5 bg-white focus:outline-none @error('marca_id') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror">
                @foreach ($marcas as $marca)
                    <option value="{{ $marca->id }}" {{ old('marca_id', $bien->marca_id) == $marca->id ? 'selected' : '' }}>
                        {{ $marca->nombre }}
                    </option>
                @endforeach
            </select>
            @error('marca_id')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Modelo</label>
            <input type="text" name="modelo" value="{{ old('modelo', $bien->modelo) }}"
                class="border rounded px-2 py-1 focus:outline-none @error('modelo') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('modelo')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Categoría *</label>
            <select name="categoria_id" class="border rounded px-2 py-1.5 bg-white focus:outline-none @error('categoria_id') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror">
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $bien->categoria_id) == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Estado *</label>
            <select name="estado" class="border rounded px-2 py-1.5 bg-white focus:outline-none @error('estado') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror">
                <option value="Disponible" {{ old('estado', $bien->estado) == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="Regular" {{ old('estado', $bien->estado) == 'Regular' ? 'selected' : '' }}>Regular</option>
                <option value="Mantenimiento" {{ old('estado', $bien->estado) == 'Mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                <option value="Inoperativo" {{ old('estado', $bien->estado) == 'Inoperativo' ? 'selected' : '' }}>Inoperativo</option>
            </select>
            @error('estado')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col col-span-1 md:col-span-2">
            <label class="font-semibold text-gray-700 mb-1">Descripción</label>
            <input type="text" name="descripcion" value="{{ old('descripcion', $bien->descripcion) }}"
                class="border rounded px-2 py-1 focus:outline-none @error('descripcion') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('descripcion')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="col-span-1 md:col-span-2 mt-2">
            <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-500">
                Guardar
            </button>
        </div>
    </form>
@endsection
