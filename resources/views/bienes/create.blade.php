@extends('layouts.base')
@section('subtitulo', 'Nuevo bien')
@section('boton-crear')
    <a href="{{ route('bienes.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap shrink-0 bg-red-700 text-white px-4 py-2 rounded hover:bg-red-500">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Regresar</span>
    </a>
@endsection

@section('contenido')
    <form action="{{ route('bienes.store') }}" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-6 rounded shadow">
        @csrf

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Código Patrimonial *</label>
            <input type="text" name="codigo" placeholder="Ej: BN-001" value="{{ old('codigo') }}"
                class="border rounded px-2 py-1 focus:outline-none @error('codigo') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('codigo')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Nombre del Bien *</label>
            <input type="text" name="nombre" placeholder="Ej: Laptop HP ProBook" value="{{ old('nombre') }}"
                class="border rounded px-2 py-1 focus:outline-none @error('nombre') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('nombre')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Marca *</label>
            <select name="marca_id" class="border rounded px-2 py-1.5 bg-white focus:outline-none @error('marca_id') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror">
                <option value="" disabled {{ old('marca_id') ? '' : 'selected' }}>Seleccione una marca...</option>
                @foreach ($marcas as $marca)
                    <option value="{{ $marca->id }}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>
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
            <input type="text" name="modelo" placeholder="Ej: ProBook 450 G8" value="{{ old('modelo') }}"
                class="border rounded px-2 py-1 focus:outline-none @error('modelo') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('modelo')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Categoría *</label>
            <select name="categoria_id" class="border rounded px-2 py-1.5 bg-white focus:outline-none @error('categoria_id') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror">
                <option value="" disabled {{ old('categoria_id') ? '' : 'selected' }}>Seleccione una categoría...</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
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
                <option value="Disponible" {{ old('estado') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="Regular" {{ old('estado') == 'Regular' ? 'selected' : '' }}>Regular</option>
                <option value="Mantenimiento" {{ old('estado') == 'Mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                <option value="Inoperativo" {{ old('estado') == 'Inoperativo' ? 'selected' : '' }}>Inoperativo</option>
            </select>
            @error('estado')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col col-span-1 md:col-span-2">
            <label class="font-semibold text-gray-700 mb-1">Descripción</label>
            <input type="text" name="descripcion" placeholder="Detalles adicionales del bien..." value="{{ old('descripcion') }}"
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
