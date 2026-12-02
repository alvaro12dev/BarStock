<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\Categoria;
use Illuminate\Support\Facades\DB;

class PanelController extends Controller
{
    public function index()
    {
        $existenciasResumen = DB::table('productos as p')->where('p.activo', true)->selectRaw('COUNT(*) AS productos_activos')
            ->selectRaw("SUM(CASE WHEN (SELECT d.cantidad FROM detalles_inventario d JOIN inventarios i ON i.id=d.inventario_id WHERE d.producto_id=p.id AND i.estado='cerrado' ORDER BY i.fecha_inicio DESC, i.id DESC LIMIT 1) = 0 THEN 1 ELSE 0 END) AS sin_existencias")
            ->selectRaw("SUM(CASE WHEN p.stock_minimo IS NOT NULL AND (SELECT d.cantidad FROM detalles_inventario d JOIN inventarios i ON i.id=d.inventario_id WHERE d.producto_id=p.id AND i.estado='cerrado' ORDER BY i.fecha_inicio DESC, i.id DESC LIMIT 1) > 0 AND (SELECT d.cantidad FROM detalles_inventario d JOIN inventarios i ON i.id=d.inventario_id WHERE d.producto_id=p.id AND i.estado='cerrado' ORDER BY i.fecha_inicio DESC, i.id DESC LIMIT 1) < p.stock_minimo THEN 1 ELSE 0 END) AS bajo_minimo")
            ->selectRaw("SUM(CASE WHEN NOT EXISTS (SELECT 1 FROM detalles_inventario d JOIN inventarios i ON i.id=d.inventario_id WHERE d.producto_id=p.id AND i.estado='cerrado') THEN 1 ELSE 0 END) AS pendientes_inventario")
            ->first();
        $productosActivos = (int) $existenciasResumen->productos_activos;
        $distribuidoresActivos = Distribuidor::where('activo', true)->count();
        $totalCategorias = Categoria::count();

        $resumenInventarios = Inventario::query()
            ->selectRaw(
                'COUNT(*) AS total, SUM(CASE WHEN estado = ? THEN 1 ELSE 0 END) AS abiertos',
                ['abierto'],
            )
            ->first();

        $inventariosRecientes = Inventario::withCount('detalles')
            ->orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $sinExistencias = (int) $existenciasResumen->sin_existencias;
        $bajoMinimo = (int) $existenciasResumen->bajo_minimo;
        $pendientesInventario = (int) $existenciasResumen->pendientes_inventario;

        return view('panel', [
            'productosActivos' => $productosActivos,
            'distribuidoresActivos' => $distribuidoresActivos,
            'totalCategorias' => $totalCategorias,
            'totalInventarios' => (int) ($resumenInventarios->total ?? 0),
            'inventariosAbiertos' => (int) ($resumenInventarios->abiertos ?? 0),
            'inventariosRecientes' => $inventariosRecientes,
            'ultimoInventario' => $inventariosRecientes->first(),
            'sinExistencias' => $sinExistencias,
            'bajoMinimo' => $bajoMinimo,
            'pendientesInventario' => $pendientesInventario,
        ]);
    }
}
