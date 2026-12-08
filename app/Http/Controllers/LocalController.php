<?php

namespace App\Http\Controllers;

use App\Models\Local;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LocalController extends Controller
{
    public function __construct()
    {
        // Si manejas permisos con Spatie, puedes descomentar estas líneas:
        // $this->middleware('permission:ver-local|crear-local|editar-local|borrar-local', ['only' => ['index']]);
        // $this->middleware('permission:crear-local', ['only' => ['create','store']]);
        // $this->middleware('permission:editar-local', ['only' => ['edit','update']]);
        // $this->middleware('permission:borrar-local', ['only' => ['destroy']]);
    }

    /**
     * Listado de Locales / Sucursales
     */
    public function index(): View
    {
        $locales = Local::paginate(10);
        return view('locales.index', compact('locales'));
    }

    /**
     * Formulario de creación
     */
    public function create(): View
    {
        return view('locales.crear');
    }

    /**
     * Almacenar nuevo Local
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre'    => 'required|string|max:255|unique:locales,nombre',
            'direccion' => 'nullable|string|max:500',
            'telefono'  => 'nullable|string|max:20',
        ]);

        Local::create($request->all());

        return redirect()->route('locales')
                         ->with('success', 'Sucursal registrada exitosamente.');
    }

    /**
     * Formulario de edición
     */
    public function edit($id): View
    {
        $local = Local::findOrFail($id);
        return view('locales.editar', compact('local'));
    }

    /**
     * Actualizar Local
     */
    public function update(Request $request, $id)
    {
        $local = Local::findOrFail($id);

        $request->validate([
            'nombre'    => 'required|string|max:255|unique:locales,nombre,' . $local->id,
            'direccion' => 'nullable|string|max:500',
            'telefono'  => 'nullable|string|max:20',
        ]);

        $local->update($request->all());

        return redirect()->route('locales')
                         ->with('success', 'Datos de la sucursal actualizados.');
    }

    /**
     * Eliminar Local (Valida si tiene equipos asociados para evitar errores)
     */
    public function destroy($id): RedirectResponse
    {
        $local = Local::findOrFail($id);

        // Opcional: Validar si la sucursal tiene teléfonos/equipos en el inventario antes de borrar
        if ($local->inventarios()->count() > 0) {
            return redirect()->route('locales')
                             ->with('error', 'No se puede eliminar esta sucursal porque tiene equipos celulares asociados en el inventario.');
        }

        $local->delete();

        return redirect()->route('locales')
                         ->with('success', 'Sucursal eliminada del sistema.');
    }
}