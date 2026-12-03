<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Ubicacion;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::with('ubicacion')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $ubicaciones = Ubicacion::all();
        return view('usuarios.create', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dni'          => 'required|digits:8|unique:usuarios,dni',
            'nombre'       => 'required|string|max:255',
            'apellido'     => 'required|string|max:255',
            'rol'          => 'required|in:Docente,Estudiante,Auxiliar,Administrativo',
            'ubicacion_id' => 'required|exists:ubicacions,id',
        ]);

        try {
            Usuario::create([
                'dni'          => $request->dni,
                'nombre'       => $request->nombre,
                'apellido'     => $request->apellido,
                'rol'          => $request->rol,
                'ubicacion_id' => $request->ubicacion_id,
            ]);

            return redirect()->route('usuarios.index')
                ->with('correcto', 'Usuario creado correctamente.');
        } catch (\Exception ) {
            return redirect()->route('usuarios.index')
                ->with('error', 'Error al crear el usuario: ' );
            }
        }

        public function edit($id)
        {
            $usuario = Usuario::findOrFail($id);
            $ubicaciones = Ubicacion::all();
        return view('usuarios.edit', compact('usuario', 'ubicaciones'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dni'          => 'required|digits:8|unique:usuarios,dni,' . $id,
            'nombre'       => 'required|string|max:255',
            'apellido'     => 'required|string|max:255',
            'rol'          => 'required|in:Docente,Estudiante,Auxiliar,Administrativo',
            'ubicacion_id' => 'required|exists:ubicacions,id',
        ]);

        try {
            $usuario = Usuario::findOrFail($id);
            $usuario->update([
                'dni'          => $request->dni,
                'nombre'       => $request->nombre,
                'apellido'     => $request->apellido,
                'rol'          => $request->rol,
                'ubicacion_id' => $request->ubicacion_id,
            ]);

            return redirect()->route('usuarios.index')
                ->with('correcto', 'Usuario actualizado correctamente.');
        } catch (\Exception ) {
            return redirect()->route('usuarios.index')
                ->with('error', 'Error al actualizar el usuario: ' );
        }
    }

    public function destroy($id)
    {
        try {
            $usuario = Usuario::findOrFail($id);
            $usuario->delete();
            return redirect()->route('usuarios.index')
                ->with('correcto', 'Usuario eliminado correctamente.');
        } catch (\Exception) {
            return redirect()->route('usuarios.index')
                ->with('error', 'Error al eliminar el usuario: ' );
        }
    }
}
