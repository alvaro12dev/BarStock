<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlertaExistenciasController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'tipo' => 'nullable|in:sin_existencias,bajo_minimo,pendiente',
            'distribuidor_id' => 'nullable|integer|exists:distribuidores,id',
            'categoria_id' => 'nullable|integer|exists:categorias,id',
        ]);
        $productos = Producto::with(['distribuidor', 'categoria'])
            ->where('activo', true)
            ->when($filtros['distribuidor_id'] ?? null, fn ($q, $id) => $q->where('distribuidor_id', $id))
            ->when($filtros['categoria_id'] ?? null, fn ($q, $id) => $q->where('categoria_id', $id))
            ->get();
        $detalles = DB::table('detalles_inventario as d')->join('inventarios as i', 'i.id', '=', 'd.inventario_id')
            ->where('i.estado', 'cerrado')->select('d.*', 'i.fecha_inicio')
            ->whereNotExists(function ($q) {
                $q->selectRaw('1')->from('detalles_inventario as d2')->join('inventarios as i2', 'i2.id', '=', 'd2.inventario_id')
                    ->whereColumn('d2.producto_id', 'd.producto_id')->where('i2.estado', 'cerrado')
                    ->where(function ($newer) {
                        $newer->whereColumn('i2.fecha_inicio', '>', 'i.fecha_inicio')
                            ->orWhere(function ($tie) { $tie->whereColumn('i2.fecha_inicio', '=', 'i.fecha_inicio')->whereColumn('i2.id', '>', 'i.id'); });
                    });
            })->get()->keyBy('producto_id');

        $alertas = $productos->map(function ($producto) use ($detalles) {
            $detalle = $detalles->get($producto->id);
            $tipo = !$detalle ? 'pendiente' : ((float) $detalle->cantidad === 0.0 ? 'sin_existencias' :
                ($producto->stock_minimo !== null && (float) $detalle->cantidad < (float) $producto->stock_minimo ? 'bajo_minimo' : null));
            return $tipo ? ['producto' => $producto, 'cantidad' => $detalle?->cantidad, 'tipo' => $tipo] : null;
        })->filter()->when($filtros['tipo'] ?? null, fn ($items, $tipo) => $items->where('tipo', $tipo))->values();

        return view('existencias.index', [
            'alertas' => $alertas,
            'distribuidores' => \App\Models\Distribuidor::orderBy('nombre')->get(),
            'categorias' => \App\Models\Categoria::orderBy('nombre')->get(),
            'filtros' => $filtros,
        ]);
    }
}
