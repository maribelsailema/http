<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Autores;

class AutoresController extends Controller
{

    public function index()
    {
        return response()->json(
            Autores::with('libros')->get()
        );
    }

   
    public function store(Request $request)
    {
        $autor = Autores::create([
            'idAutor' => $request->idAutor,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo
        ]);

        return response()->json($autor, 201);
    }


    public function update(Request $request, $idAutor)
    {
        $autor = Autores::where('idAutor', $idAutor)->firstOrFail();

        $autor->update([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo
        ]);

        return response()->json(['mensaje' => 'Se actualizó correctamente']);
    }

    
    public function destroy($idAutor)
    {
        $autor = Autores::where('idAutor', $idAutor)->firstOrFail();
        $autor->delete();

        return response()->json(['mensaje' => 'Se eliminó correctamente']);
    }
}