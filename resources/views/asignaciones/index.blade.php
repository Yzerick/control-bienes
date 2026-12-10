@extends('layouts.base')
@section('subtitulo', 'asignaciones')
@section('boton-crear')
<a href="{{ route('asignaciones.create') }}" class="inline-flex items-center gap-2 whitespace-nowrap shrink-0 bg-cyan-700 text-white px-4 py-2 rounded hover:bg-cyan-500 font-medium">
    <i class="fa-solid fa-plus"></i>
    <span>Nueva Asignación</span>
</a>
@endsection

@section('contenido')
<h1 class="text-xl font-bold text-gray-800 mb-4">Lista de asignaciones</h1>

@if(session('correcto'))
<div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
    {{ session('correcto') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
    {{ session('error') }}
</div>
@endif

<div class="w-full overflow-x-auto">
    <table class="min-w-full shadow-2xs bg-white rounded overflow-hidden">
        <thead class="bg-gray-200 border border-gray-300 text-gray-700">
            <tr>
                <th class="py-2 text-left px-3">Usuario Responsable</th>
                <th class="py-2 text-left px-3">Bienes Asignados</th>
                <th class="py-2 text-left px-3">Fecha Entrega</th>
                <th class="py-2 text-left px-3">Observación</th>
                <th class="py-2 text-left px-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($asignaciones as $asignacion)
            <tr class="hover:bg-gray-50">
                <td class="px-3 py-2 border-b border-gray-300 border-l font-medium">
                    {{ $asignacion->usuario ? $asignacion->usuario->nombre . ' ' . $asignacion->usuario->apellido : 'Usuario eliminado' }}
                </td>
                <td class="px-3 py-2 border-b border-gray-300">
                    @foreach ($asignacion->bienes as $bien)
                        <div class="text-sm">
                            <span class="font-mono font-semibold text-cyan-700">{{ $bien->codigo }}</span> - {{ $bien->nombre }}
                        </div>
                    @endforeach
                </td>
                <td class="px-3 py-2 border-b border-gray-300">{{ $asignacion->fecha_entrega }}</td>
                <td class="px-3 py-2 border-b border-gray-300">{{ $asignacion->observacion ?? 'Sin observaciones' }}</td>
                <td x-data="{ open: false }" class="px-3 py-2 border-b border-gray-300 border-r">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('asignaciones.edit', $asignacion->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white rounded text-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span class="hidden md:inline">Editar</span>
                        </a>
                        <button type="button" @click="open = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded text-sm">
                            <i class="fa-solid fa-trash"></i>
                            <span class="hidden md:inline">Eliminar</span>
                        </button>
                    </div>

                    <!-- CONFIRMAR ELIMINAR CON ALPINE.JS -->
                    <div x-show="open" style="display: none;" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
                        <div @click.away="open = false" class="bg-white p-5 rounded shadow-lg max-w-sm w-full">
                            <h1 class="bg-red-600 text-white font-bold p-2 rounded flex items-center gap-2">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>Confirmar Eliminación</span>
                            </h1>
                            <p class="px-2 mt-4 mb-4 text-gray-700">
                                ¿Estás seguro de que deseas eliminar esta asignación de "{{ $asignacion->usuario->nombre ?? 'este usuario' }}"?
                            </p>
                            <div class="bg-gray-100 p-2 rounded flex justify-end gap-2">
                                <button type="button" @click="open = false" class="px-4 py-1.5 bg-gray-400 hover:bg-gray-500 text-white rounded">
                                    Cancelar
                                </button>
                                <form action="{{ route('asignaciones.destroy', $asignacion->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded">
                                        <i class="fa-solid fa-trash"></i>
                                        <span>Eliminar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-6 text-center text-gray-500 border border-gray-300">
                    No hay asignaciones registradas todavía. Haz clic en "Nueva Asignación" para crear la primera.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
