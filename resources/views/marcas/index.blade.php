@extends('layouts.base')
@section('subtitulo', 'Marcas')
@section('boton-crear')
    <a href="{{ route('marcas.create') }}" class="inline-flex items-center gap-2 whitespace-nowrap shrink-0 bg-cyan-700 text-white px-4 py-2 rounded hover:bg-cyan-500">
        <span>Crear Marca</span>
    </a>
@endsection

@section('contenido')
    @if (session('success'))
        <div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Lista de marcas</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-2 px-4 border-b text-left">ID</th>
                        <th class="py-2 px-4 border-b text-left">Nombre</th>
                        <th class="py-2 px-4 border-b text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($marcas as $marca)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-4 border-b">{{ $marca->id }}</td>
                            <td class="py-2 px-4 border-b">{{ $marca->nombre }}</td>
                            <td class="py-2 px-4 border-b flex gap-2">
                                <a href="{{ route('marcas.edit', $marca) }}" class="bg-green-600 hover:bg-green-500 text-white px-3 py-1 rounded text-sm">
                                    Editar
                                </a>
                                <form action="{{ route('marcas.destroy', $marca) }}" method="POST" onsubmit="return confirm('¿Eliminar esta marca?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded text-sm">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 px-4 text-center text-gray-500">No hay marcas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
