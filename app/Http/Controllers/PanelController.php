<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\Categoria;

class PanelController extends Controller
{
    public function index()
    {
        $productosActivos = Producto::where('activo', true)->count();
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

        return view('panel', [
            'productosActivos' => $productosActivos,
            'distribuidoresActivos' => $distribuidoresActivos,
            'totalCategorias' => $totalCategorias,
            'totalInventarios' => (int) ($resumenInventarios->total ?? 0),
            'inventariosAbiertos' => (int) ($resumenInventarios->abiertos ?? 0),
            'inventariosRecientes' => $inventariosRecientes,
            'ultimoInventario' => $inventariosRecientes->first(),
        ]);
    }
}
