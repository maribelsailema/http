<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libros;

class LibrosController extends Controller
{
    public function index()
    {
        return response()->json(
            Libros::with('autor')->get()
        );
    }

    public function store(Request $request)
    {
        $libro = Libros::create([
            'idLibro' => $request->idLibro,
            'titulo' => $request->titulo,
            'anio_publicacion' => $request->anio_publicacion,
            'id_autor' => $request->id_autor
        ]);

        return response()->json($libro, 201);
    }

    public function update(Request $request, $idLibro)
    {
        $libro = Libros::where('idLibro', $idLibro)->firstOrFail();

        $libro->update([
            'titulo' => $request->titulo,
            'anio_publicacion' => $request->anio_publicacion,
            'id_autor' => $request->id_autor
        ]);

        return response()->json(['mensaje' => 'Se actualizó correctamente']);
    }

    public function destroy($idLibro)
    {
        $libro = Libros::where('idLibro', $idLibro)->firstOrFail();
        $libro->delete();

        return response()->json(['mensaje' => 'Se eliminó correctamente']);
    }

    public function buscar($titulo)
    {
        $libros = Libros::where('titulo', 'like', "%$titulo%")
                        ->with('autor')
                        ->get();

        return response()->json($libros);
    }
}