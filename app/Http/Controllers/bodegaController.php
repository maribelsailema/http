<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bodega;

class BodegaController extends Controller
{
    public function index()
    {
        return response()->json(
            Bodega::with('productos')->get()
        );
    }

    public function store(Request $request)
    {
        $bodega = Bodega::create([
            'id' => $request->id,
            'nombre' => $request->nombre,
            'ubicacion' => $request->ubicacion
        ]);

        if($request->productos){
            $bodega->productos()->sync($request->productos);
        }

        return response()->json($bodega);
    }

    public function update(Request $request, $id)
    {
        $bodega = Bodega::findOrFail($id);

        $bodega->update([
            'nombre' => $request->nombre,
            'ubicacion' => $request->ubicacion
        ]);

        if($request->productos){
            $bodega->productos()->sync($request->productos);
        }

        return response()->json(['mensaje'=>'actualizado']);
    }

    public function destroy($id)
    {
        $bodega = Bodega::findOrFail($id);
        $bodega->delete();

        return response()->json(['mensaje'=>'eliminado']);
    }
    public function buscar($nombre)
{
    return response()->json(
        Bodega::where('nombre','like',"%$nombre%")->get()
    );
}
}