<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        return response()->json(
            Producto::with('bodegas')->get()
        );
    }

    public function store(Request $request)
    {
        $producto = Producto::create([
            'id' => $request->id,
            'nombre' => $request->nombre,
            'cantidad' => $request->cantidad,
            'stock' => $request->stock,
            'precio' => $request->precio
        ]);

        if($request->bodegas){
            $producto->bodegas()->sync($request->bodegas);
        }

        return response()->json($producto);
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $producto->update([
            'nombre' => $request->nombre,
            'cantidad' => $request->cantidad,
            'stock' => $request->stock,
            'precio' => $request->precio
        ]);

        if($request->bodegas){
            $producto->bodegas()->sync($request->bodegas);
        }

        return response()->json(['mensaje' => 'actualizado']);
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return response()->json(['mensaje' => 'eliminado']);
    }

    public function buscar($nombre)
{
    return response()->json(
        Producto::with('bodegas')
        ->where('nombre','like',"%$nombre%")
        ->get()
    );
}

}