<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Distribuidor;
use App\Models\Inventario;

class PanelController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();

        $totalDistribuidores = Distribuidor::count();

        $totalInventarios = Inventario::count();

        return view('panel', compact(
            'totalProductos',
            'totalDistribuidores',
            'totalInventarios'
        ));
    }
}