<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\DetalleInventario;


class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventarios = Inventario::orderBy('fecha_inicio', 'desc')->get();

        return view('inventarios.index', compact('inventarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'observaciones' => 'nullable|string',
        ]);

        $datosValidados['estado'] = 'abierto';

        Inventario::create($datosValidados);

        return redirect()
            ->route('inventarios.index')
            ->with('success', 'Inventario creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $inventario = Inventario::with('detalles.producto.distribuidor')
            ->findOrFail($id);

        return view('inventarios.show', compact('inventario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function productos(string $id)
    {
        $inventario = Inventario::findOrFail($id);

        $productos = Producto::with('distribuidor', 'categoria')
            ->where('activo', true)
            ->orderBy('distribuidor_id')
            ->orderBy('nombre')
            ->get();

        $productosRegistrados = $inventario->detalles()
            ->pluck('producto_id')
            ->toArray();

        return view('inventarios.productos', compact(
            'inventario',
            'productos',
            'productosRegistrados'
        ));
    }

    public function guardarProductos(Request $request, string $id)
    {
        $inventario = Inventario::findOrFail($id);

        if ($inventario->estado === 'cerrado') {
            return redirect()
                ->route('inventarios.show', $inventario->id)
                ->with('error', 'No puedes modificar un inventario cerrado.');
        }

        $datosValidados = $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*' => 'required|integer|exists:productos,id',
        ]);

        foreach ($datosValidados['productos'] as $productoId) {
            $inventario->detalles()->firstOrCreate(
                ['producto_id' => $productoId],
                ['cantidad' => 0]
            );
        }

        return redirect()
            ->route('inventarios.show', $inventario->id)
            ->with('success', 'Productos añadidos al inventario correctamente.');
    }

    public function actualizarCantidades(Request $request, string $id)
    {
        $inventario = Inventario::findOrFail($id);

        if ($inventario->estado === 'cerrado') {
            return redirect()
                ->route('inventarios.show', $inventario->id)
                ->with('error', 'No puedes modificar un inventario cerrado.');
        }

        $datosValidados = $request->validate([
            'cantidades' => 'required|array',
            'cantidades.*' => 'required|numeric|min:0|max:9999999.999',
        ]);

        foreach ($datosValidados['cantidades'] as $detalleId => $cantidad) {
            $detalle = $inventario->detalles()->find($detalleId);

            if ($detalle) {
                $detalle->update([
                    'cantidad' => $cantidad,
                ]);
            }
        }

        return redirect()
            ->route('inventarios.show', $inventario->id)
            ->with('success', 'Cantidades actualizadas correctamente.');
    }

    public function cerrar(string $id)
    {
        $inventario = Inventario::findOrFail($id);

        if ($inventario->estado === 'cerrado') {
            return redirect()
                ->route('inventarios.show', $inventario->id)
                ->with('error', 'Este inventario ya está cerrado.');
        }

        $inventario->update([
            'estado' => 'cerrado',
            'fecha_cierre' => now()->toDateString(),
        ]);

        return redirect()
            ->route('inventarios.show', $inventario->id)
            ->with('success', 'Inventario cerrado correctamente. Ya forma parte del histórico.');
    }
}
