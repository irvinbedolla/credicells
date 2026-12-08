<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Marca;
use Illuminate\Http\Request;

class TiendaPublicaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inicializamos la consulta trayendo solo lo disponible + la relación de imágenes
        $query = Inventario::with('imagenes')->where('estatus', 'Disponible');

        // 2. FILTRADO DINÁMICO: Si el cliente seleccionó una marca, filtramos por ella
        if ($request->has('marca') && $request->marca != '') {
            $query->where('marca', $request->marca);
        }

        // 3. Obtenemos los registros
        $equipos = $query->get();

        // 4. Obtenemos la lista de marcas que REALMENTE tienen stock disponible
        $marcasDisponibles = Inventario::where('estatus', 'Disponible')
                                       ->distinct()
                                       ->pluck('marca');

        return view('tienda.index', compact('equipos', 'marcasDisponibles'));
    }

    public function tiendaPublica(Request $request)
    {
        // Obtenemos todas las marcas registradas dinámicamente
        $marcasDisponibles = Marca::orderBy('nombre', 'asc')->pluck('nombre');

        // Inicializamos la consulta con la relación 'imagenes'
        $query = Inventario::with('imagenes')->where('estatus', 'Disponible');

        if ($request->has('marca') && $request->marca != '') {
            $query->where('marca', $request->marca);
        }

        $equipos = $query->get();

        return view('tienda.index', compact('equipos', 'marcasDisponibles'));
    }
}