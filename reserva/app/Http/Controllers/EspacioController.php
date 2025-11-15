<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use Illuminate\Http\Request;

class EspacioController extends Controller
{
    public function reservas()
{
    return $this->hasMany(Reserva::class);
}

    public function index()
    {
        $espacios = Espacio::paginate(10);
        return view('espacios.index', compact('espacios'));
    }

    public function create()
    {
        return view('espacios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
            'ubicacion' => 'required|string|max:255',
        ]);

        Espacio::create($request->all());

        return redirect()->route('espacios.index')->with('success', 'Espacio creado correctamente.');
    }

public function edit(Espacio $espacio)
{
    $tieneReservas = $espacio->reservas()->exists();

    return view('espacios.edit', compact('espacio', 'tieneReservas'));
}

    public function update(Request $request, Espacio $espacio)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
            'ubicacion' => 'required|string|max:255',
        ]);

        $espacio->update($request->all());

        return redirect()->route('espacios.index')->with('success', 'Espacio actualizado correctamente.');
    }

    public function destroy(Espacio $espacio)
{
    // Verificar si tiene reservas asociadas
    if ($espacio->reservas()->exists()) {
        return redirect()
            ->route('espacios.index')
            ->with('error', 'No puedes eliminar este espacio porque tiene reservas asociadas.');
    }

    // Si no tiene reservas, proceder con el borrado
    $espacio->delete();

    return redirect()
        ->route('espacios.index')
        ->with('success', 'Espacio eliminado correctamente.');
}

}
