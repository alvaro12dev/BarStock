<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\DetalleInventario;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Services\ReportDataService;


class InventarioController extends Controller
{
    public function comparativa()
    {
        $inventarios = Inventario::where('estado', 'cerrado')
            ->orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->get();

        return view('inventarios.comparativa', compact('inventarios'));
    }

    public function comparar(Request $request, ReportDataService $reports)
    {
        $inventariosCerrados = Rule::exists('inventarios', 'id')
            ->where('estado', 'cerrado');

        $datosValidados = $request->validate([
            'inventario_1' => ['required', 'integer', $inventariosCerrados],
            'inventario_2' => ['required', 'integer', $inventariosCerrados, 'different:inventario_1'],
        ], [
            'inventario_1.exists' => 'Selecciona un inventario cerrado válido.',
            'inventario_2.exists' => 'Selecciona un inventario cerrado válido.',
            'inventario_2.different' => 'Selecciona dos inventarios diferentes.',
        ]);

        $inventario1 = Inventario::findOrFail($datosValidados['inventario_1']);
        $inventario2 = Inventario::findOrFail($datosValidados['inventario_2']);
        ['inventario1' => $inventario1, 'inventario2' => $inventario2, 'filas' => $filas] = $reports->comparison($inventario1, $inventario2);
        $stocks = $reports->currentStocks($filas->pluck('producto.id')->all());

        return view('inventarios.resultado-comparativa', compact('inventario1', 'inventario2', 'filas', 'stocks'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validador = Validator::make($request->query(), [
            'estado' => 'nullable|in:abierto,cerrado',
            'anio' => 'nullable|integer|digits:4|between:1000,9999',
            'mes' => 'nullable|integer|between:1,12',
        ]);

        if ($validador->fails()) {
            return redirect()
                ->route('inventarios.index')
                ->withErrors($validador)
                ->withInput($request->query());
        }

        $filtros = $validador->validated();

        $consulta = Inventario::withCount('detalles');

        if (!empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        if (!empty($filtros['anio'])) {
            $consulta->whereYear('fecha_inicio', $filtros['anio']);
        }

        if (!empty($filtros['mes'])) {
            $consulta->whereMonth('fecha_inicio', $filtros['mes']);
        }

        $inventarios = $consulta
            ->orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('inventarios.index', compact('inventarios', 'filtros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventarios.create', ['plantillas' => \App\Models\PlantillaInventario::orderBy('nombre')->get()]);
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
            'plantilla_id' => 'nullable|exists:plantillas_inventario,id',
        ]);

        $datosValidados['estado'] = 'abierto';

        $plantillaId = $datosValidados['plantilla_id'] ?? null;
        unset($datosValidados['plantilla_id']);
        $inventario = DB::transaction(function () use ($datosValidados, $plantillaId) {
            $inventario = Inventario::create($datosValidados);
            if ($plantillaId) {
                $plantilla = \App\Models\PlantillaInventario::with('productos')->findOrFail($plantillaId);
                foreach ($plantilla->productos as $producto) $inventario->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 0]);
            }
            return $inventario;
        });

        return redirect()
            ->route('inventarios.index')
            ->with('success', 'Inventario creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, ReportDataService $reports)
    {
        $inventario = Inventario::with('detalles.producto.distribuidor', 'detalles.producto.categoria')
            ->findOrFail($id);
        $grupos = $inventario->detalles->sortBy(fn ($d) => strtolower($d->producto->distribuidor?->nombre ?? 'Sin distribuidor').'|'.strtolower($d->producto->nombre))->groupBy(fn ($d) => $d->producto->distribuidor?->nombre ?? 'Sin distribuidor');
        $stocks = $reports->currentStocks($inventario->detalles->pluck('producto_id')->all());

        return view('inventarios.show', compact('inventario', 'grupos', 'stocks'));
    }

    public function productos(string $id, ReportDataService $reports)
    {
        $inventario = Inventario::findOrFail($id);

        if ($inventario->estado === 'cerrado') {
            return redirect()
                ->route('inventarios.show', $inventario->id)
                ->with('error', 'No puedes modificar un inventario cerrado.');
        }

        $productos = Producto::with('distribuidor', 'categoria')
            ->where('activo', true)
            ->orderByRaw('CASE WHEN distribuidor_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('distribuidor_id')
            ->orderBy('nombre')
            ->get();
        $gruposProductos = $productos->groupBy(fn ($p) => $p->distribuidor?->nombre ?? 'Sin distribuidor');

        $productosRegistrados = $inventario->detalles()
            ->pluck('producto_id')
            ->toArray();
        $stocks = $reports->currentStocks($productos->modelKeys());

        return view('inventarios.productos', compact(
            'inventario',
            'productos',
            'gruposProductos',
            'stocks',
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

        return DB::transaction(function () use ($id, $datosValidados) {
            $inventario = Inventario::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($inventario->estado === 'cerrado') {
                return redirect()
                    ->route('inventarios.show', $inventario->id)
                    ->with('error', 'No puedes modificar un inventario cerrado.');
            }

            foreach ($datosValidados['productos'] as $productoId) {
                $inventario->detalles()->firstOrCreate(
                    ['producto_id' => $productoId],
                    ['cantidad' => 0]
                );
            }

            return redirect()
                ->route('inventarios.show', $inventario->id)
                ->with('success', 'Productos añadidos al inventario correctamente.');
        });
    }

    public function quitarProducto(string $id, string $detalleId)
    {
        return DB::transaction(function () use ($id, $detalleId) {
            $inventario = Inventario::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($inventario->estado === 'cerrado') {
                return redirect()->route('inventarios.show', $inventario)->with('error', 'No puedes modificar un inventario cerrado.');
            }
            $inventario->detalles()->whereKey($detalleId)->delete();
            return redirect()->route('inventarios.show', $inventario)->with('success', 'Producto retirado del inventario.');
        });
    }

    public function actualizarCantidades(Request $request, string $id)
    {
        $inventario = Inventario::findOrFail($id);

        if ($inventario->estado === 'cerrado') {
            return redirect()
                ->route('inventarios.show', $inventario->id)
                ->with('error', 'No puedes modificar un inventario cerrado.');
        }

        $validador = Validator::make($request->all(), [
            'cantidades' => 'required|array',
            'cantidades.*' => 'required|numeric|min:0|max:9999999.999',
            'observaciones' => 'nullable|array',
            'observaciones.*' => 'nullable|string',
        ], [
            'cantidades.*.numeric' => 'La cantidad debe ser un número válido.',
            'cantidades.*.min' => 'La cantidad no puede ser negativa.',
            'cantidades.*.max' => 'La cantidad no puede superar 9999999.999.',
            'cantidades.*.required' => 'La cantidad es obligatoria.',
        ]);

        $validador->after(function ($validador) use ($request, $id) {
            $cantidades = $request->input('cantidades', []);
            if (!is_array($cantidades) || $validador->errors()->isNotEmpty()) {
                return;
            }

            $productosPorDetalle = DetalleInventario::query()
                ->with('producto:id,unidad_medida')
                ->where('inventario_id', $id)
                ->whereIn('id', array_keys($cantidades))
                ->get()
                ->keyBy('id');

            foreach ($cantidades as $detalleId => $cantidad) {
                $detalle = $productosPorDetalle->get($detalleId);
                if ($detalle?->producto?->unidad_medida === 'unidades'
                    && filter_var((string) $cantidad, FILTER_VALIDATE_INT) === false) {
                    $validador->errors()->add(
                        "cantidades.{$detalleId}",
                        'La cantidad debe ser un número entero para productos medidos en unidades.'
                    );
                }
            }
        });

        $datosValidados = $validador->validate();

        return DB::transaction(function () use ($id, $datosValidados) {
            $inventario = Inventario::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($inventario->estado === 'cerrado') {
                return redirect()
                    ->route('inventarios.show', $inventario->id)
                    ->with('error', 'No puedes modificar un inventario cerrado.');
            }

            foreach ($datosValidados['cantidades'] as $detalleId => $cantidad) {
                $detalle = $inventario->detalles()->find($detalleId);

                if ($detalle) {
                    $detalle->update([
                        'cantidad' => $cantidad,
                        'observaciones' => $datosValidados['observaciones'][$detalleId] ?? null,
                    ]);
                }
            }

            return redirect()
                ->route('inventarios.show', $inventario->id)
                ->with('success', 'Cantidades actualizadas correctamente.');
        });
    }

    public function cerrar(string $id)
    {
        return DB::transaction(function () use ($id) {
            $inventario = Inventario::whereKey($id)->lockForUpdate()->firstOrFail();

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
        });
    }
}
