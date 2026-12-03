<?php

namespace App\Services;

use App\Models\Inventario;
use App\Models\Producto;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportDataService
{
    public function inventory(Inventario $inventario): array
    {
        $inventario->loadMissing(['detalles.producto.distribuidor', 'detalles.producto.categoria']);
        $detalles = $inventario->detalles->sortBy(fn ($d) => strtolower($d->producto->distribuidor?->nombre ?? 'Sin distribuidor').'|'.strtolower($d->producto->nombre));

        return ['inventario' => $inventario, 'grupos' => $detalles->groupBy(fn ($d) => $d->producto->distribuidor?->nombre ?? 'Sin distribuidor')];
    }

    public function comparison(Inventario $inventario1, Inventario $inventario2): array
    {
        $inventarios = Inventario::with(['detalles.producto.distribuidor', 'detalles.producto.categoria'])
            ->whereIn('id', [$inventario1->id, $inventario2->id])->get()->keyBy('id');
        $inventario1 = $inventarios->get($inventario1->id);
        $inventario2 = $inventarios->get($inventario2->id);
        $detalles1 = $inventario1->detalles->keyBy('producto_id');
        $detalles2 = $inventario2->detalles->keyBy('producto_id');
        $ids = $detalles1->keys()->merge($detalles2->keys())->unique();

        $filas = $ids->map(function ($productoId) use ($detalles1, $detalles2) {
            $detalle1 = $detalles1->get($productoId);
            $detalle2 = $detalles2->get($productoId);
            $producto = ($detalle1 ?? $detalle2)->producto;
            $compatible = !$detalle1 || !$detalle2 || $detalle1->producto->unidad_medida === $detalle2->producto->unidad_medida;
            $cantidad1 = $detalle1 ? (float) $detalle1->cantidad : null;
            $cantidad2 = $detalle2 ? (float) $detalle2->cantidad : null;
            $variacion = $detalle1 && $detalle2 && $compatible ? $cantidad2 - $cantidad1 : null;
            if (!$detalle1 || !$detalle2) { $estado = 'solo_uno'; $porcentaje = null; }
            elseif (!$compatible) { $estado = 'incompatible'; $porcentaje = null; }
            elseif ($variacion > 0) { $estado = 'aumento'; $porcentaje = $cantidad1 > 0 ? ($variacion / $cantidad1) * 100 : null; }
            elseif ($variacion < 0) { $estado = 'disminucion'; $porcentaje = $cantidad1 > 0 ? ($variacion / $cantidad1) * 100 : null; }
            else { $estado = 'sin_cambios'; $porcentaje = $cantidad1 > 0 ? 0.0 : ($cantidad2 === 0.0 ? 0.0 : null); }
            return ['producto' => $producto, 'cantidad1' => $cantidad1, 'cantidad2' => $cantidad2, 'variacion' => $variacion,
                'porcentaje' => $porcentaje, 'estado' => $estado, 'solo_inventario' => $detalle1 && !$detalle2 ? 1 : (!$detalle1 && $detalle2 ? 2 : null),
                'compatible' => $compatible];
        })->sortBy(fn ($fila) => strtolower($fila['producto']->nombre))->values();

        return compact('inventario1', 'inventario2', 'filas');
    }

    /** Latest closed count per product; open inventories are deliberately excluded. */
    public function currentStocks(?array $productIds = null): Collection
    {
        if ($productIds === []) return collect();

        return $this->latestClosedStocksQuery($productIds)->get()->keyBy('producto_id');
    }

    /** Counts active products by their latest confirmed stock state for the dashboard. */
    public function stockSummary(): array
    {
        $summary = DB::table('productos as p')
            ->leftJoinSub($this->latestClosedStocksQuery(), 'stock_actual', 'stock_actual.producto_id', '=', 'p.id')
            ->where('p.activo', true)
            ->selectRaw('COUNT(p.id) AS productos_activos')
            ->selectRaw('SUM(CASE WHEN stock_actual.producto_id IS NOT NULL AND stock_actual.cantidad = 0 THEN 1 ELSE 0 END) AS sin_existencias')
            ->selectRaw('SUM(CASE WHEN p.stock_minimo IS NOT NULL AND stock_actual.cantidad > 0 AND stock_actual.cantidad < p.stock_minimo THEN 1 ELSE 0 END) AS bajo_minimo')
            ->selectRaw('SUM(CASE WHEN stock_actual.producto_id IS NULL THEN 1 ELSE 0 END) AS pendientes_inventario')
            ->first();

        return [
            'productos_activos' => (int) ($summary->productos_activos ?? 0),
            'sin_existencias' => (int) ($summary->sin_existencias ?? 0),
            'bajo_minimo' => (int) ($summary->bajo_minimo ?? 0),
            'pendientes_inventario' => (int) ($summary->pendientes_inventario ?? 0),
        ];
    }

    public function alerts(array $filtros = []): Collection
    {
        $productos = Producto::with(['distribuidor', 'categoria'])->where('activo', true)
            ->when($filtros['distribuidor_id'] ?? null, fn ($q, $id) => $q->where('distribuidor_id', $id))
            ->when($filtros['categoria_id'] ?? null, fn ($q, $id) => $q->where('categoria_id', $id))->get();
        $detalles = $this->currentStocks($productos->modelKeys());

        return $productos->map(function ($producto) use ($detalles) {
            $detalle = $detalles->get($producto->id);
            $tipo = !$detalle ? 'pendiente' : ((float) $detalle->cantidad === 0.0 ? 'sin_existencias' :
                ($producto->stock_minimo !== null && (float) $detalle->cantidad < (float) $producto->stock_minimo ? 'bajo_minimo' : null));
            return $tipo ? ['producto' => $producto, 'cantidad' => $detalle?->cantidad, 'tipo' => $tipo] : null;
        })->filter()->when($filtros['tipo'] ?? null, fn ($items, $tipo) => $items->where('tipo', $tipo))->values();
    }

    private function latestClosedStocksQuery(?array $productIds = null)
    {
        return DB::table('detalles_inventario as d')
            ->join('inventarios as i', 'i.id', '=', 'd.inventario_id')
            ->where('i.estado', 'cerrado')
            ->select('d.producto_id', 'd.cantidad')
            ->when($productIds !== null, fn ($query) => $query->whereIn('d.producto_id', $productIds))
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('detalles_inventario as d2')
                    ->join('inventarios as i2', 'i2.id', '=', 'd2.inventario_id')
                    ->whereColumn('d2.producto_id', 'd.producto_id')
                    ->where('i2.estado', 'cerrado')
                    ->where(fn ($newer) => $newer
                        ->whereColumn('i2.fecha_inicio', '>', 'i.fecha_inicio')
                        ->orWhere(fn ($tie) => $tie
                            ->whereColumn('i2.fecha_inicio', '=', 'i.fecha_inicio')
                            ->whereColumn('i2.id', '>', 'i.id')));
            });
    }
}
