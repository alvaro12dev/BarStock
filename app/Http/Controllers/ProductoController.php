<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Distribuidor;
use App\Models\Categoria;
use App\Services\ReportDataService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ReportDataService $reports)
    {
        $productos = Producto::with(['distribuidor', 'categoria'])
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        $stocks = $reports->currentStocks($productos->modelKeys());

        return view('productos.index', compact('productos', 'stocks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $distribuidores = Distribuidor::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $categorias = Categoria::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('productos.create', compact(
            'distribuidores',
            'categorias'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'nombre' => 'required|string|max:255',
            'distribuidor_id' => ['required', 'exists:distribuidores,id'],
            'categoria_id' => 'required|exists:categorias,id',
            'unidad_medida' => 'required|in:kg,g,L,ml,unidades',
            'observaciones' => 'nullable|string',
            'activo' => 'required|boolean',
            'stock_minimo' => 'nullable|numeric|min:0|max:9999999.999',
        ], [
            'nombre.unique' => 'Ya existe un producto con ese nombre para este distribuidor.',
        ]);
        $this->validarNombreUnico($request, $datosValidados['distribuidor_id']);
        $this->validarStockUnidades($request, $datosValidados['unidad_medida']);

        try {
            Producto::create($datosValidados);
        } catch (QueryException $exception) {
            $this->lanzarSiNombreDuplicado($exception);
            throw $exception;
        }

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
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
        $producto = Producto::findOrFail($id);

        $distribuidores = Distribuidor::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $categorias = Categoria::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('productos.edit', compact(
            'producto',
            'distribuidores',
            'categorias'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);

        $datosValidados = $request->validate([
            'nombre' => 'required|string|max:255',
            'distribuidor_id' => ['required', 'exists:distribuidores,id'],
            'categoria_id' => 'required|exists:categorias,id',
            'unidad_medida' => 'required|in:kg,g,L,ml,unidades',
            'observaciones' => 'nullable|string',
            'activo' => 'required|boolean',
            'stock_minimo' => 'nullable|numeric|min:0|max:9999999.999',
        ], [
            'nombre.unique' => 'Ya existe un producto con ese nombre para este distribuidor.',
        ]);
        $this->validarNombreUnico($request, $datosValidados['distribuidor_id'], $producto);
        $this->validarStockUnidades($request, $datosValidados['unidad_medida']);

        if (
            $datosValidados['unidad_medida'] !== $producto->unidad_medida
            && $producto->detallesInventario()->exists()
        ) {
            return back()
                ->withErrors(['unidad_medida' => 'No se puede cambiar la unidad porque el producto ya tiene registros en inventarios.'])
                ->withInput();
        }

        try {
            $producto->update($datosValidados);
        } catch (QueryException $exception) {
            $this->lanzarSiNombreDuplicado($exception);
            throw $exception;
        }

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);

        if ($producto->detallesInventario()->exists()) {
            return redirect()->route('productos.index')
                ->with('error', 'No se puede eliminar este producto porque tiene registros en inventarios. Puedes desactivarlo.');
        }

        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    private function validarStockUnidades(Request $request, string $unidad): void
    {
        if ($unidad === 'unidades' && $request->filled('stock_minimo') && (float) $request->input('stock_minimo') !== floor((float) $request->input('stock_minimo'))) {
            throw \Illuminate\Validation\ValidationException::withMessages(['stock_minimo' => 'Para productos por unidades, el stock mínimo debe ser entero.']);
        }
    }

    private function validarNombreUnico(Request $request, int|string $distribuidorId, ?Producto $producto = null): void
    {
        $regla = Rule::unique('productos', 'nombre')
            ->where(fn ($consulta) => $consulta->where('distribuidor_id', $distribuidorId));

        if ($producto) {
            $regla->ignore($producto->id);
        }

        Validator::make($request->only('nombre'), [
            'nombre' => [$regla],
        ], [
            'nombre.unique' => 'Ya existe un producto con ese nombre para este distribuidor.',
        ])->validate();
    }

    private function lanzarSiNombreDuplicado(QueryException $exception): void
    {
        $codigo = (string) ($exception->errorInfo[1] ?? '');
        $mensaje = strtolower($exception->getMessage());
        $esClaveDuplicada = $codigo === '1062'
            || str_contains($mensaje, 'unique constraint failed');

        if ($esClaveDuplicada && str_contains($mensaje, 'productos')) {
            throw ValidationException::withMessages([
                'nombre' => 'Ya existe un producto con ese nombre para este distribuidor.',
            ]);
        }
    }
}
