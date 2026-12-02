<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Services\ReportDataService;
use App\Support\SimpleXlsx;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class InformeExportController extends Controller
{
    public function inventarioExcel(Inventario $inventario, ReportDataService $reports, SimpleXlsx $xlsx)
    {
        ['grupos' => $grupos] = $reports->inventory($inventario);
        $rows = [];
        foreach ($grupos as $distribuidor => $detalles) foreach ($detalles as $detalle) {
            $rows[] = [$detalle->producto->nombre, $distribuidor, $detalle->producto->categoria?->nombre ?? '', (float) $detalle->cantidad,
                $detalle->producto->unidad_medida, $detalle->observaciones ?? ''];
        }
        return $xlsx->download($this->filename('inventario', $inventario->nombre), 'Inventario: '.$inventario->nombre,
            $this->inventoryMetadata($inventario), ['Producto', 'Distribuidor', 'Categoría', 'Cantidad', 'Unidad', 'Observaciones'], $rows, [3]);
    }

    public function inventarioPdf(Inventario $inventario, ReportDataService $reports)
    {
        ['grupos' => $grupos] = $reports->inventory($inventario);
        $pdfGroups = $grupos->map(fn ($detalles) => $detalles->map(fn ($d) => [$d->producto->nombre, (float) $d->cantidad.' '.$d->producto->unidad_medida, $d->observaciones ?: '—'])->all())->all();
        return $this->pdf('Inventario: '.$inventario->nombre, $this->inventoryMetadata($inventario),
            ['Producto', 'Cantidad', 'Observaciones'], $pdfGroups, $this->filename('inventario', $inventario->nombre, 'pdf'));
    }

    public function comparativaExcel(Request $request, ReportDataService $reports, SimpleXlsx $xlsx)
    {
        [$first, $second] = $this->comparisonIds($request);
        $data = $reports->comparison($first, $second);
        $rows = $data['filas']->map(fn ($f) => [$f['producto']->nombre, $f['producto']->distribuidor?->nombre ?? 'Sin distribuidor', $f['producto']->unidad_medida,
            $f['cantidad1'], $f['cantidad2'], $f['compatible'] && $f['variacion'] !== null ? $f['variacion'] : null])->all();
        return $xlsx->download('comparativa_'.$first->fecha_inicio->format('Ymd').'_vs_'.$second->fecha_inicio->format('Ymd').'.xlsx', 'Comparativa de inventarios', [
            ['Generado', now()->format('d/m/Y H:i:s')], ['Inventario 1', $first->nombre.' ('.$first->fecha_inicio->format('d/m/Y').', '.$first->estado.')'],
            ['Inventario 2', $second->nombre.' ('.$second->fecha_inicio->format('d/m/Y').', '.$second->estado.')'],
            ['Criterio', 'Las diferencias representan variaciones de existencias entre recuentos, no consumo real.'],
        ], ['Producto', 'Distribuidor', 'Unidad', 'Cantidad 1', 'Cantidad 2', 'Diferencia'], $rows, [3, 4, 5]);
    }

    public function comparativaPdf(Request $request, ReportDataService $reports)
    {
        [$first, $second] = $this->comparisonIds($request);
        $data = $reports->comparison($first, $second);
        $groups = $this->groupRowsByDistributor($data['filas'], fn ($f) => [$f['producto']->nombre, $f['producto']->unidad_medida,
            $f['cantidad1'] ?? '—', $f['cantidad2'] ?? '—', $f['compatible'] && $f['variacion'] !== null ? $f['variacion'] : '—']);
        return $this->pdf('Comparativa de inventarios', [
            ['Generado', now()->format('d/m/Y H:i:s')], ['Inventario 1', $first->nombre.' · '.$first->fecha_inicio->format('d/m/Y').' · '.ucfirst($first->estado)],
            ['Inventario 2', $second->nombre.' · '.$second->fecha_inicio->format('d/m/Y').' · '.ucfirst($second->estado)],
        ], ['Producto', 'Unidad', 'Cantidad 1', 'Cantidad 2', 'Diferencia'], $groups,
            'comparativa_'.$first->fecha_inicio->format('Ymd').'_vs_'.$second->fecha_inicio->format('Ymd').'.pdf',
            'Las diferencias reflejan variaciones de existencias entre inventarios y no representan necesariamente el consumo real.');
    }

    public function alertasExcel(Request $request, ReportDataService $reports, SimpleXlsx $xlsx)
    {
        $filtros = $this->alertFilters($request);
        $alertas = $reports->alerts($filtros);
        $labels = ['sin_existencias' => 'Sin existencias', 'bajo_minimo' => 'Por debajo del stock mínimo', 'pendiente' => 'Pendiente de control'];
        $rows = $alertas->map(fn ($a) => [$a['producto']->nombre, $a['producto']->distribuidor?->nombre ?? 'Sin distribuidor', $a['producto']->categoria?->nombre ?? '',
            $a['cantidad'] ?? 'Sin datos', $a['producto']->stock_minimo ?? '', $a['producto']->unidad_medida, $labels[$a['tipo']]])->all();
        return $xlsx->download('alertas_existencias_'.now()->format('Ymd_His').'.xlsx', 'Alertas de existencias', [['Generado', now()->format('d/m/Y H:i:s')]],
            ['Producto', 'Distribuidor', 'Categoría', 'Cantidad registrada', 'Stock mínimo', 'Unidad', 'Tipo de alerta'], $rows, [3, 4]);
    }

    public function alertasPdf(Request $request, ReportDataService $reports)
    {
        $filtros = $this->alertFilters($request);
        $labels = ['sin_existencias' => 'Sin existencias', 'bajo_minimo' => 'Por debajo del stock mínimo', 'pendiente' => 'Pendiente de control'];
        $alertas = $reports->alerts($filtros);
        $groups = $this->groupRowsByDistributor($alertas, fn ($a) => [$a['producto']->nombre, $a['categoria'] ?? $a['producto']->categoria?->nombre ?? '—',
            $a['cantidad'] ?? 'Sin datos', $a['producto']->stock_minimo ?? '—', $a['producto']->unidad_medida, $labels[$a['tipo']]]);
        return $this->pdf('Alertas de existencias', [['Generado', now()->format('d/m/Y H:i:s')]],
            ['Producto', 'Categoría', 'Cantidad', 'Stock mínimo', 'Unidad', 'Tipo de alerta'], $groups, 'alertas_existencias_'.now()->format('Ymd_His').'.pdf');
    }

    private function comparisonIds(Request $request): array
    {
        $closed = Rule::exists('inventarios', 'id')->where('estado', 'cerrado');
        $ids = $request->validate(['inventario_1' => ['required', 'integer', $closed], 'inventario_2' => ['required', 'integer', $closed, 'different:inventario_1']]);
        return [Inventario::findOrFail($ids['inventario_1']), Inventario::findOrFail($ids['inventario_2'])];
    }

    private function alertFilters(Request $request): array
    {
        return $request->validate(['tipo' => 'nullable|in:sin_existencias,bajo_minimo,pendiente', 'distribuidor_id' => 'nullable|integer|exists:distribuidores,id', 'categoria_id' => 'nullable|integer|exists:categorias,id']);
    }

    private function inventoryMetadata(Inventario $inventario): array
    {
        return [['Generado', now()->format('d/m/Y H:i:s')], ['Inicio', $inventario->fecha_inicio->format('d/m/Y')],
            ['Cierre', $inventario->fecha_cierre?->format('d/m/Y') ?? 'Pendiente'], ['Estado', ucfirst($inventario->estado)]];
    }

    private function pdf(string $title, array $metadata, array $headers, array $groups, string $filename, ?string $note = null)
    {
        return Pdf::loadView('informes.pdf', compact('title', 'metadata', 'headers', 'groups', 'note'))
            ->setPaper('a4', 'landscape')->download($filename);
    }

    private function filename(string $prefix, string $name, string $extension = 'xlsx'): string
    {
        return $prefix.'_'.(Str::slug($name) ?: 'informe').'.'.$extension;
    }

    private function groupRowsByDistributor($items, callable $rowMapper): array
    {
        $groups = [];
        foreach ($items as $item) {
            $producto = $item['producto'];
            $name = $producto->distribuidor?->nombre ?? 'Sin distribuidor';
            $groups[$name][] = $rowMapper($item);
        }
        ksort($groups, SORT_NATURAL | SORT_FLAG_CASE);
        return $groups;
    }
}
