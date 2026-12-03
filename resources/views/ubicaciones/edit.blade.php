@extends('layouts.base')
@section('subtitulo', 'Editar ubicación')
@section('boton-crear')
    <a href="{{ route('ubicaciones.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap shrink-0 bg-red-700 text-white px-4 py-2 rounded hover:bg-red-500">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Regresar</span>
    </a>
@endsection

@section('contenido')
    <form action="{{ route('ubicaciones.update', $ubicacion->id) }}" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $ubicacion->nombre) }}"
                class="border rounded px-2 py-1 focus:outline-none @error('nombre') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('nombre')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Descripción</label>
            <input type="text" name="descripcion" value="{{ old('descripcion', $ubicacion->descripcion) }}"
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
