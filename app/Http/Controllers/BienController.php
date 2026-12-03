<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bien;
use App\Models\Categoria;
use App\Models\Marca;

class BienController extends Controller
{
    public function index()
    {
        $bienes = Bien::with(['categoria', 'marca'])->get();
        return view('bienes.index', compact('bienes'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        $marcas = Marca::all();
        return view('bienes.create', compact('categorias', 'marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo'       => 'required|string|max:50|unique:biens,codigo',
            'nombre'       => 'required|string|max:255',
            'marca_id'     => 'required|exists:marcas,id',
            'modelo'       => 'nullable|string|max:100',
            'estado'       => 'required|string|max:50',
            'descripcion'  => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        try {
            Bien::create($request->only([
                'codigo',
                'nombre',
                'marca_id',
                'modelo',
                'estado',
                'descripcion',
                'categoria_id',
            ]));

            return redirect()->route('bienes.index')
                ->with('correcto', 'Bien registrado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('bienes.index')
                ->with('error', 'Error al registrar el bien.');
        }
    }

    public function edit($id)
    {
        $bien = Bien::findOrFail($id);
        $categorias = Categoria::all();
        $marcas = Marca::all();
        return view('bienes.edit', compact('bien', 'categorias', 'marcas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'codigo'       => 'required|string|max:50|unique:biens,codigo,' . $id,
            'nombre'       => 'required|string|max:255',
            'marca_id'     => 'required|exists:marcas,id',
            'modelo'       => 'nullable|string|max:100',
            'estado'       => 'required|string|max:50',
            'descripcion'  => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        try {
            $bien = Bien::findOrFail($id);
            $bien->update($request->only([
                'codigo',
                'nombre',
                'marca_id',
                'modelo',
                'estado',
                'descripcion',
                'categoria_id',
            ]));

            return redirect()->route('bienes.index')
                ->with('correcto', 'Bien actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('bienes.index')
                ->with('error', 'Error al actualizar el bien.');
        }
    }

    public function destroy($id)
    {
        try {
            $bien = Bien::findOrFail($id);
            $bien->delete();
            return redirect()->route('bienes.index')
                ->with('correcto', 'Bien eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('bienes.index')
                ->with('error', 'Error al eliminar el bien.');
        }
    }
}
