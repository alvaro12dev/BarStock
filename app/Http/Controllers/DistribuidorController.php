<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribuidor;

class DistribuidorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $distribuidores = Distribuidor::orderBy('nombre')->paginate(15)->withQueryString();

        return view('distribuidores.index', compact('distribuidores'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('distribuidores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'nombre' => 'required|string|max:255',
            'contacto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'observaciones' => 'nullable|string',
            'activo' => 'required|boolean',
        ]);

        Distribuidor::create($datosValidados);

        return redirect()
            ->route('distribuidores.index')
            ->with('success', 'Distribuidor registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $distribuidor = Distribuidor::findOrFail($id);

        return view('distribuidores.edit', compact('distribuidor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $distribuidor = Distribuidor::findOrFail($id);

        $datosValidados = $request->validate([
            'nombre' => 'required|string|max:255',
            'contacto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'observaciones' => 'nullable|string',
            'activo' => 'required|boolean',
        ]);

        $distribuidor->update($datosValidados);

        return redirect()
            ->route('distribuidores.index')
            ->with('success', 'Distribuidor actualizado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $distribuidor = Distribuidor::findOrFail($id);

        if ($distribuidor->productos()->exists()) {
            return redirect()
                ->route('distribuidores.index')
                ->with('error', 'No se puede eliminar este distribuidor porque tiene productos asociados. Puedes desactivarlo.');
        }

        $distribuidor->delete();

        return redirect()
            ->route('distribuidores.index')
            ->with('success', 'Distribuidor eliminado correctamente.');
    }
}
