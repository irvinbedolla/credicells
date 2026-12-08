<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::orderBy('nombre', 'asc')->paginate(10);
        return view('marcas.index', compact('marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:marcas,nombre|max:50'
        ]);

        Marca::create(['nombre' => strtoupper($request->nombre)]);

        return redirect()->back()->with('success', 'Marca agregada correctamente.');
    }

    public function update(Request $request, $id)
    {
        $marca = Marca::findOrFail($id);
        $request->validate([
            'nombre' => 'required|max:50|unique:marcas,nombre,' . $marca->id
        ]);

        $marca->update(['nombre' => strtoupper($request->nombre)]);

        return redirect()->back()->with('success', 'Marca actualizada correctamente.');
    }

    public function destroy($id)
    {
        $marca = Marca::findOrFail($id);
        $marca->delete();

        return redirect()->back()->with('success', 'Marca eliminada correctamente.');
    }
}