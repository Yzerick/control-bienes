@extends('layouts.base')
@section('subtitulo', 'Editar usuario')
@section('boton-crear')
    <a href="{{ route('usuarios.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap shrink-0 bg-red-700 text-white px-4 py-2 rounded hover:bg-red-500">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Regresar</span>
    </a>
@endsection

@section('contenido')
    <form action="{{ route('usuarios.update', $usuario->id) }}" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">DNI *</label>
            <input type="text" name="dni" maxlength="8" value="{{ old('dni', $usuario->dni) }}"
                class="border rounded px-2 py-1 focus:outline-none @error('dni') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('dni')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}"
                class="border rounded px-2 py-1 focus:outline-none @error('nombre') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('nombre')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Apellido *</label>
            <input type="text" name="apellido" value="{{ old('apellido', $usuario->apellido) }}"
                class="border rounded px-2 py-1 focus:outline-none @error('apellido') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror"/>
            @error('apellido')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <label class="font-semibold text-gray-700 mb-1">Rol *</label>
            <select name="rol" class="border rounded px-2 py-1.5 bg-white focus:outline-none @error('rol') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror">
                <option value="Docente" {{ old('rol', $usuario->rol) == 'Docente' ? 'selected' : '' }}>Docente</option>
                <option value="Estudiante" {{ old('rol', $usuario->rol) == 'Estudiante' ? 'selected' : '' }}>Estudiante</option>
                <option value="Auxiliar" {{ old('rol', $usuario->rol) == 'Auxiliar' ? 'selected' : '' }}>Auxiliar</option>
                <option value="Administrativo" {{ old('rol', $usuario->rol) == 'Administrativo' ? 'selected' : '' }}>Administrativo</option>
            </select>
            @error('rol')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col col-span-1 md:col-span-2">
            <label class="font-semibold text-gray-700 mb-1">Ubicación *</label>
            <select name="ubicacion_id" class="border rounded px-2 py-1.5 bg-white focus:outline-none @error('ubicacion_id') border-red-500 @else border-gray-300 focus:border-cyan-600 @enderror">
                @foreach ($ubicaciones as $ubicacion)
                    <option value="{{ $ubicacion->id }}" {{ old('ubicacion_id', $usuario->ubicacion_id) == $ubicacion->id ? 'selected' : '' }}>
                        {{ $ubicacion->nombre }}
                    </option>
                @endforeach
            </select>
            @error('ubicacion_id')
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
