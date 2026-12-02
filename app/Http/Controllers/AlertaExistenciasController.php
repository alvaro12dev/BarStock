<?php

namespace App\Http\Controllers;

use App\Services\ReportDataService;
use Illuminate\Http\Request;

class AlertaExistenciasController extends Controller
{
    public function index(Request $request, ReportDataService $reports)
    {
        $filtros = $request->validate([
            'tipo' => 'nullable|in:sin_existencias,bajo_minimo,pendiente',
            'distribuidor_id' => 'nullable|integer|exists:distribuidores,id',
            'categoria_id' => 'nullable|integer|exists:categorias,id',
        ]);
        $alertas = $reports->alerts($filtros);

        return view('existencias.index', [
            'alertas' => $alertas,
            'distribuidores' => \App\Models\Distribuidor::orderBy('nombre')->get(),
            'categorias' => \App\Models\Categoria::orderBy('nombre')->get(),
            'filtros' => $filtros,
        ]);
    }
}
