@extends('layouts.base')
@section('subtitulo', 'Editar asignación')
@section('boton-crear')
    <a href="{{ route('asignaciones.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap shrink-0 bg-red-700 text-white px-4 py-2 rounded hover:bg-red-500">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Regresar</span>
    </a>
@endsection

@section('contenido')
    <form action="{{ route('asignaciones.update', $asignacion->id) }}" method="post" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="flex flex-col">
                <label class="font-semibold text-gray-700 mb-1">Usuario Responsable *</label>
                <select name="usuario_id" class="border border-gray-300 rounded px-2 py-1.5 bg-white">
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" {{ old('usuario_id', $asignacion->usuario_id) == $usuario->id ? 'selected' : '' }}>
                            {{ $usuario->dni }} - {{ $usuario->nombre }} {{ $usuario->apellido }}
                        </option>
                    @endforeach
                </select>
                @error('usuario_id')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label class="font-semibold text-gray-700 mb-1">Fecha de Entrega *</label>
                <input type="date" name="fecha_entrega" value="{{ old('fecha_entrega', $asignacion->fecha_entrega) }}"
                    class="border border-gray-300 rounded px-2 py-1"/>
                @error('fecha_entrega')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col md:col-span-2">
                <label class="font-semibold text-gray-700 mb-1">Observación</label>
                <input type="text" name="observacion" value="{{ old('observacion', $asignacion->observacion) }}"
                    class="border border-gray-300 rounded px-2 py-1"/>
            </div>
        </div>

        <div class="mb-4">
            <label class="font-semibold text-gray-700 mb-1 block">Agregar Bien *</label>
            <div class="flex gap-2">
                <select id="select_bien" class="flex-1 border border-gray-300 rounded px-2 py-1.5 bg-white">
                    <option value="">Seleccione un bien...</option>
                    @foreach ($bienes as $bien)
                        <option value="{{ $bien->id }}">{{ $bien->codigo }} - {{ $bien->nombre }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="agregarBien()" class="bg-cyan-700 text-white px-4 py-1.5 rounded hover:bg-cyan-500">
                    Agregar
                </button>
            </div>
            @error('bienes')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <table class="min-w-full border border-gray-300 mb-4">
            <thead class="bg-gray-200 text-gray-700">
                <tr>
                    <th class="py-2 px-3 text-left border-b">Bien</th>
                    <th class="py-2 px-3 text-left border-b">Acción</th>
                </tr>
            </thead>
            <tbody id="lista_bienes">
                @foreach ($asignacion->bienes as $bien)
                    <tr>
                        <td class="py-2 px-3 border-b">
                            {{ $bien->codigo }} - {{ $bien->nombre }}
                            <input type="hidden" name="bienes[]" value="{{ $bien->id }}">
                        </td>
                        <td class="py-2 px-3 border-b">
                            <button type="button" onclick="this.parentElement.parentElement.remove()" class="bg-red-600 text-white px-3 py-1 rounded">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-500">
            Guardar
        </button>
    </form>

    <script>
        function agregarBien() {
            var select = document.getElementById('select_bien');
            var id = select.value;
            var texto = select.options[select.selectedIndex].text;

            if (id == '') {
                alert('Seleccione un bien primero');
                return;
            }

            var tabla = document.getElementById('lista_bienes');
            var fila = `
                <tr>
                    <td class="py-2 px-3 border-b">
                        ${texto}
                        <input type="hidden" name="bienes[]" value="${id}">
                    </td>
                    <td class="py-2 px-3 border-b">
                        <button type="button" onclick="this.parentElement.parentElement.remove()" class="bg-red-600 text-white px-3 py-1 rounded">
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
            tabla.innerHTML += fila;
            select.value = '';
        }
    </script>
@endsection
